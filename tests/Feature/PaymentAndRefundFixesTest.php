<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\FeePayment;
use App\Models\OnlineTransaction;
use App\Models\Setting;
use App\Models\State;
use App\Models\Student;
use App\Models\StudentCoinTransaction;
use App\Models\StudentFee;
use App\Models\User;
use App\Services\CoinService;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentAndRefundFixesTest extends TestCase
{
    use DatabaseTransactions;

    private function makeContext(string $suffix = 'PR'): array
    {
        $state = State::first() ?? State::create(['name' => 'Test State', 'code' => 'TS']);
        $district = District::where('state_id', $state->id)->first()
            ?? District::create(['state_id' => $state->id, 'name' => 'Test District']);
        $category = CourseCategory::first()
            ?? CourseCategory::create(['name' => 'IT & Software', 'slug' => 'it-pr-' . uniqid(), 'status' => true]);

        $centre = Centre::create([
            'centre_code'      => 'CTR-' . $suffix . '-' . rand(100, 999),
            'centre_name'      => "PR Test Centre {$suffix}",
            'director_name'    => 'Director',
            'mobile'           => '98' . rand(10000000, 99999999),
            'email'            => 'ctr_' . strtolower($suffix) . '_' . uniqid() . '@example.com',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'New Delhi',
            'address'          => 'Test Address',
            'pincode'          => '110001',
            'affiliation_date' => now()->toDateString(),
            'status'           => 'active',
        ]);

        $centreUser = User::factory()->create(['role' => 'centre', 'centre_id' => $centre->id, 'is_active' => true]);
        $adminUser = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        $course = Course::create([
            'category_id' => $category->id, 'course_code' => 'CPR-' . rand(100, 999),
            'course_name' => "Course {$suffix}", 'slug' => 'course-' . strtolower($suffix) . '-' . uniqid(),
            'duration' => '6 Months', 'duration_months' => 6, 'eligibility' => '10th Pass',
            'course_fee' => 8000, 'default_course_fee' => 8000, 'status' => true,
        ]);

        $wallet = CentreWallet::create([
            'centre_id' => $centre->id, 'balance' => 0, 'total_credited' => 0, 'total_debited' => 0, 'status' => 'active',
        ]);

        return compact('state', 'district', 'category', 'centre', 'centreUser', 'adminUser', 'course', 'wallet');
    }

    public function test_bug1_centre_wallet_razorpay_button_renders_checkout_and_deduplicates_callback(): void
    {
        $ctx = $this->makeContext('B1');
        Setting::set('online_payment_enabled', '1');
        Setting::set('coin_rate_inr', '1');
        config([
            'services.payment.mode'                 => 'sandbox',
            'services.payment.razorpay.key_id'      => 'rzp_test_wallet_123',
            'services.payment.razorpay.key_secret'  => 'wallet_secret_123',
        ]);
        Http::fake(['https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_wallet_rzp_1000'], 200)]);

        // Top-up page after redirect must render the Razorpay checkout card & verification form
        $topupPage = $this->actingAs($ctx['centreUser'])->followingRedirects()->post(route('centre.wallet.recharge.initiate'), [
            'amount'         => 1000,
            'payment_method' => 'UPI',
        ]);
        $topupPage->assertStatus(200)
            ->assertSee('id="onlineOrderCheckoutCard"', false)
            ->assertSee('id="rzpWalletVerifyForm"', false)
            ->assertSee('id="btnRzpWalletCheckout"', false)
            ->assertSee('order_wallet_rzp_1000', false);

        // Complete verification callback -> wallet credited +1000 Coins
        $sig = PaymentGatewayService::generateSignature('order_wallet_rzp_1000', 'pay_rzp_w_1');
        $this->actingAs($ctx['centreUser'])->post(route('centre.wallet.recharge.verify'), [
            'order_id'           => 'order_wallet_rzp_1000',
            'gateway_payment_id' => 'pay_rzp_w_1',
            'gateway_signature'  => $sig,
        ])->assertRedirect(route('centre.wallet.index'));

        $this->assertEquals(1000.0, (float) $ctx['wallet']->fresh()->balance);

        // Duplicate callback -> wallet must NOT double-credit
        $this->actingAs($ctx['centreUser'])->post(route('centre.wallet.recharge.verify'), [
            'order_id'           => 'order_wallet_rzp_1000',
            'gateway_payment_id' => 'pay_rzp_w_1',
            'gateway_signature'  => $sig,
        ])->assertRedirect(route('centre.wallet.index'));

        $this->assertEquals(1000.0, (float) $ctx['wallet']->fresh()->balance);
    }

    public function test_bug2_public_payment_matches_displayed_admission_and_checks_outstanding_on_server(): void
    {
        $ctx = $this->makeContext('B2');
        Setting::set('online_payment_enabled', '1');
        config([
            'services.payment.mode'                 => 'sandbox',
            'services.payment.razorpay.key_id'      => 'rzp_test_pub_123',
            'services.payment.razorpay.key_secret'  => 'pub_secret_123',
        ]);
        Http::fake(['https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_pub_match_1'], 200)]);

        $course2 = Course::create([
            'category_id' => $ctx['category']->id, 'course_code' => 'CPR2-' . rand(100, 999),
            'course_name' => 'Second Active Course', 'slug' => 'course2-' . uniqid(),
            'duration' => '3 Months', 'duration_months' => 3, 'eligibility' => '10th Pass',
            'course_fee' => 500, 'default_course_fee' => 500, 'status' => true,
        ]);

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Two Admissions Student',
            'father_name' => 'Father', 'dob' => '2003-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-2ADM-' . rand(100, 999), 'registration_no' => 'RG-2ADM-' . rand(100, 999),
            'status' => 'enrolled',
        ]);

        // Admission 1: ₹8,000 due (older)
        $adm1 = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-1-' . rand(1000, 9999), 'admission_date' => now()->subDays(10)->toDateString(),
            'course_fee' => 8000, 'net_fee' => 8000, 'total_paid' => 0, 'status' => 'active',
        ]);
        // Admission 2: ₹500 due (newer)
        $adm2 = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $course2->id,
            'admission_no' => 'ADM-2-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 500, 'net_fee' => 500, 'total_paid' => 0, 'status' => 'active',
        ]);

        // Lookup for adm1 shows ₹8,000 and sets hidden admission_id = adm1->id
        $page1 = $this->get(route('payment.index', ['roll_no' => $student->roll_no, 'admission_id' => $adm1->id]));
        $page1->assertStatus(200)
            ->assertSee('8,000.00', false)
            ->assertSee('name="admission_id" value="' . $adm1->id . '"', false);

        // Initiate ₹8,000 for adm1 -> order attaches to adm1 (NOT adm2!)
        $okOrder = $this->postJson(route('payment.initiate'), [
            'payer_name'      => $student->full_name,
            'payer_mobile'    => $student->mobile,
            'student_roll_no' => $student->roll_no,
            'admission_id'    => $adm1->id,
            'purpose'         => 'Course Tuition Fee',
            'amount'          => 8000,
            'payment_method'  => 'UPI',
        ]);
        $okOrder->assertStatus(200);
        $txn = OnlineTransaction::where('order_id', $okOrder->json('order_id'))->first();
        $this->assertEquals($adm1->id, $txn->admission_id);

        // Trying to initiate ₹8,000 tuition on adm2 (only ₹500 due) -> rejected server-side (422)
        $badOrder = $this->postJson(route('payment.initiate'), [
            'payer_name'      => $student->full_name,
            'payer_mobile'    => $student->mobile,
            'student_roll_no' => $student->roll_no,
            'admission_id'    => $adm2->id,
            'purpose'         => 'Course Tuition Fee',
            'amount'          => 8000,
            'payment_method'  => 'UPI',
        ]);
        $badOrder->assertStatus(422);
    }

    public function test_bug3_cash_fee_refund_reverses_installment_allocation_and_only_that_payments_reward_coins(): void
    {
        $ctx = $this->makeContext('B3');
        Setting::set('coin_rate_inr', '1');

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Cash Refund Student',
            'father_name' => 'Father', 'dob' => '2003-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-CR-' . rand(100, 999), 'registration_no' => 'RG-CR-' . rand(100, 999),
            'status' => 'enrolled', 'coin_balance' => 0,
        ]);
        $adm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-CR-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 1500, 'net_fee' => 1500, 'total_paid' => 0, 'status' => 'active',
        ]);
        $inst1 = StudentFee::create([
            'student_id' => $student->id, 'admission_id' => $adm->id, 'centre_id' => $ctx['centre']->id,
            'title' => 'Inst 1', 'installment_no' => 1, 'due_date' => now()->toDateString(), 'amount' => 500, 'paid_amount' => 0, 'status' => 'pending',
        ]);
        $inst2 = StudentFee::create([
            'student_id' => $student->id, 'admission_id' => $adm->id, 'centre_id' => $ctx['centre']->id,
            'title' => 'Inst 2', 'installment_no' => 2, 'due_date' => now()->addMonth()->toDateString(), 'amount' => 1000, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        // Payment 1: ₹500 cash -> Inst 1 paid, +5 reward Coins
        $this->actingAs($ctx['adminUser'])->post(route('admin.fees.store'), [
            'admission_id' => $adm->id, 'amount' => 500, 'payment_mode' => 'cash',
        ])->assertRedirect();

        // Payment 2: ₹1,000 cash (auto-allocated to Inst 2) -> +10 reward Coins (total 15 Coins)
        $this->actingAs($ctx['adminUser'])->post(route('admin.fees.store'), [
            'admission_id' => $adm->id, 'amount' => 1000, 'payment_mode' => 'cash',
        ])->assertRedirect();

        $this->assertEquals(15, (int) $student->fresh()->coin_balance);
        $this->assertEquals(1500.0, (float) $adm->fresh()->total_paid);

        $payment2 = FeePayment::where('admission_id', $adm->id)->where('amount', 1000)->firstOrFail();

        // Refund Payment 2 (₹1,000)
        $this->actingAs($ctx['adminUser'])->post(route('admin.fees.refund', $payment2->id), [
            'reason' => 'Duplicate collection',
        ])->assertRedirect(route('admin.fees.index'));

        $this->assertEquals(500.0, (float) $adm->fresh()->total_paid);
        // Inst 1 preserved (₹500 paid), Inst 2 reversed (₹0 pending)
        $this->assertEquals(500.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('paid', $inst1->fresh()->status);
        $this->assertEquals(0.0, (float) $inst2->fresh()->paid_amount);
        $this->assertEquals('pending', $inst2->fresh()->status);
        // Only Payment 2's 10 reward Coins reversed; Payment 1's 5 Coins preserved
        $this->assertEquals(5, (int) $student->fresh()->coin_balance);
    }

    public function test_bug4_skill_coin_fee_refund_restores_coins_records_reversal_and_resets_installment(): void
    {
        $ctx = $this->makeContext('B4');
        Setting::set('coin_rate_inr', '1');

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Coin Refund Student',
            'father_name' => 'Father', 'dob' => '2003-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-CRF-' . rand(100, 999), 'registration_no' => 'RG-CRF-' . rand(100, 999),
            'status' => 'enrolled', 'coin_balance' => 100,
        ]);
        $adm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-CRF-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 500, 'net_fee' => 500, 'total_paid' => 0, 'status' => 'active',
        ]);
        $inst1 = StudentFee::create([
            'student_id' => $student->id, 'admission_id' => $adm->id, 'centre_id' => $ctx['centre']->id,
            'title' => 'Inst 1', 'installment_no' => 1, 'due_date' => now()->toDateString(), 'amount' => 100, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        // Student redeems all 100 Coins for ₹100 fee
        $res = CoinService::redeemStudentCoinsForFee($student, $adm, 100, 'Fee redemption');
        $coinPayment = $res['payment'];

        $this->assertEquals(0, (int) $student->fresh()->coin_balance);
        $this->assertEquals(100.0, (float) $adm->fresh()->total_paid);
        $this->assertEquals(100.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('paid', $inst1->fresh()->status);

        // Admin refunds the Coin fee payment
        $this->actingAs($ctx['adminUser'])->post(route('admin.fees.refund', $coinPayment->id), [
            'reason' => 'Fee cancelled',
        ])->assertRedirect(route('admin.fees.index'));

        $this->assertEquals(0.0, (float) $adm->fresh()->total_paid);
        $this->assertEquals(0.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('pending', $inst1->fresh()->status);
        $this->assertEquals(100, (int) $student->fresh()->coin_balance);
        $this->assertEquals(1, StudentCoinTransaction::where('student_id', $student->id)
            ->where('reference_no', "COIN-REFUND-{$coinPayment->id}")
            ->count());

        // Retry refund -> 404 (already deleted) and no double credit
        $this->actingAs($ctx['adminUser'])->post(route('admin.fees.refund', $coinPayment->id), [
            'reason' => 'Retry',
        ])->assertStatus(404);
        $this->assertEquals(100, (int) $student->fresh()->coin_balance);
    }

    public function test_admin_direct_wallet_credit_adjustment_and_qr_generation_work(): void
    {
        $ctx = $this->makeContext('DIR_ADJ');

        // 1. Centre Dynamic UPI QR endpoint works
        $qrResp = $this->actingAs($ctx['centreUser'])->getJson(route('centre.wallet.qr', ['amount' => 1500]));
        $qrResp->assertStatus(200)->assertJson(['amount' => 1500]);

        // 2. Admin direct wallet adjust page loads & credits 1500 Coins directly
        $this->actingAs($ctx['adminUser'])->get(route('admin.wallet.adjust'))->assertStatus(200);

        $adjResp = $this->actingAs($ctx['adminUser'])->post(route('admin.wallet.adjust.store'), [
            'centre_id'    => $ctx['centre']->id,
            'type'         => 'credit',
            'amount'       => 1500,
            'reference_no' => 'HO-CASH-1500',
            'description'  => 'Direct cash received at Head Office counter',
        ]);
        $adjResp->assertRedirect(route('admin.wallet.index'));

        $this->assertEquals(1500.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(1, \App\Models\CentreWalletTransaction::where('centre_id', $ctx['centre']->id)
            ->where('reference_no', 'HO-CASH-1500')
            ->where('status', 'approved')
            ->count());
    }
}
