<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\CentreWalletTransaction;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseSubject;
use App\Models\District;
use App\Models\Exam;
use App\Models\FranchiseCourseFee;
use App\Models\Setting;
use App\Models\State;
use App\Models\Student;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class CashFirstWalletCoinBugsTest extends TestCase
{
    use DatabaseTransactions;

    private function makeContext(string $suffix = 'W'): array
    {
        $state = State::first() ?? State::create(['name' => 'Test State', 'code' => 'TS']);
        $district = District::where('state_id', $state->id)->first()
            ?? District::create(['state_id' => $state->id, 'name' => 'Test District']);
        $category = CourseCategory::first()
            ?? CourseCategory::create(['name' => 'IT & Software', 'slug' => 'it-sw-' . uniqid(), 'status' => true]);

        $centre = Centre::create([
            'centre_code'    => 'CTR-' . $suffix . '-' . rand(100, 999),
            'centre_name'    => "Wallet Test Centre {$suffix}",
            'director_name'  => 'Director Name',
            'mobile'         => '98' . rand(10000000, 99999999),
            'email'          => 'ctr_' . strtolower($suffix) . '_' . uniqid() . '@example.com',
            'state_id'       => $state->id,
            'district_id'    => $district->id,
            'city'           => 'New Delhi',
            'address'        => 'Test Address',
            'pincode'          => '110001',
            'affiliation_date' => now()->toDateString(),
            'status'           => 'active',
        ]);

        $centreUser = User::factory()->create([
            'role'      => 'centre',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);

        $adminUser = User::factory()->create([
            'role'      => 'super_admin',
            'is_active' => true,
        ]);

        $course = Course::create([
            'category_id'        => $category->id,
            'course_code'        => 'CW-' . rand(100, 999),
            'course_name'        => "Course {$suffix}",
            'slug'               => 'course-' . strtolower($suffix) . '-' . uniqid(),
            'duration'           => '6 Months',
            'duration_months'    => 6,
            'eligibility'        => '10th Pass',
            'course_fee'         => 5000,
            'default_course_fee' => 5000,
            'status'             => true,
        ]);

        $wallet = CentreWallet::create([
            'centre_id'      => $centre->id,
            'balance'        => 0,
            'total_credited' => 0,
            'total_debited'  => 0,
            'status'         => 'active',
        ]);

        return compact('state', 'district', 'category', 'centre', 'centreUser', 'adminUser', 'course', 'wallet');
    }

    public function test_bug1_manual_cash_topup_succeeds_without_razorpay_keys_and_credits_only_after_approval(): void
    {
        $ctx = $this->makeContext('B1');

        Setting::set('online_payment_enabled', '0');
        Setting::set('razorpay_key_id', '');
        Setting::set('razorpay_key_secret', '');
        Setting::set('coin_rate_inr', '1');
        config([
            'services.payment.razorpay.key_id' => '',
            'services.payment.razorpay.key_secret' => '',
        ]);

        // Verify storeTopup itself contains no Razorpay/online gateway guard
        $controllerSrc = file_get_contents(app_path('Http/Controllers/Centre/CentreWalletController.php'));
        preg_match('/public function storeTopup\(.*?\n    \}/s', $controllerSrc, $m);
        $this->assertNotEmpty($m);
        $this->assertStringNotContainsString('getPublicKey', $m[0]);
        $this->assertStringNotContainsString('rzp_', $m[0]);

        $beforeBalance = (float) $ctx['wallet']->fresh()->balance;
        $beforePending = CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('status', 'pending')->count();

        $resp = $this->actingAs($ctx['centreUser'])->post(route('centre.wallet.topup.store'), [
            'amount'       => 500,
            'payment_mode' => 'cash',
            'reference_no' => 'CASH-REC-500',
            'notes'        => 'Deposited at HO counter',
        ]);

        $resp->assertRedirect(route('centre.wallet.index'));

        $pendingTxn = CentreWalletTransaction::where('centre_id', $ctx['centre']->id)
            ->where('reference_no', 'CASH-REC-500')
            ->first();
        $this->assertNotNull($pendingTxn);
        $this->assertEquals('pending', $pendingTxn->status);
        $this->assertEquals(500.0, (float) $pendingTxn->amount);
        // Wallet must NOT be credited before HO approval
        $this->assertEquals($beforeBalance, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals($beforePending + 1, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('status', 'pending')->count());

        // Head Office approval credits the 500 Coins
        $this->actingAs($ctx['adminUser'])
            ->post(route('admin.wallet.transactions.approve', $pendingTxn->id))
            ->assertRedirect();

        $this->assertEquals('approved', $pendingTxn->fresh()->status);
        $this->assertEquals(500.0, (float) $ctx['wallet']->fresh()->balance);
    }

    public function test_bug2_overlapping_approve_approve_and_approve_reject_only_decide_once(): void
    {
        $ctx = $this->makeContext('B2');
        $controller = app(\App\Http\Controllers\Admin\AdminWalletController::class);
        Auth::login($ctx['adminUser']);

        // Case A: approve / approve with two stale pending copies
        $txnA = CentreWalletTransaction::create([
            'centre_id'     => $ctx['centre']->id,
            'type'          => 'credit',
            'amount'        => 500,
            'balance_after' => 0,
            'reference_no'  => 'CASH-DUP-1',
            'payment_mode'  => 'cash',
            'description'   => 'Cash deposit 500',
            'status'        => 'pending',
        ]);

        $staleCopy1 = CentreWalletTransaction::find($txnA->id);
        $staleCopy2 = CentreWalletTransaction::find($txnA->id);

        $controller->approveTransaction(Request::create('/admin/wallet/approve', 'POST'), $staleCopy1);
        $res2 = $controller->approveTransaction(Request::create('/admin/wallet/approve', 'POST'), $staleCopy2);

        $this->assertEquals(500.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals('approved', $txnA->fresh()->status);
        $this->assertEquals(1, AuditLog::where('action', 'wallet_recharge_approved')->where('auditable_id', $txnA->id)->count());
        $this->assertStringContainsString('Only pending', (string) $res2->getSession()->get('error'));

        // Case B: approve / reject overlap with two stale pending copies
        $txnB = CentreWalletTransaction::create([
            'centre_id'     => $ctx['centre']->id,
            'type'          => 'credit',
            'amount'        => 300,
            'balance_after' => 500,
            'reference_no'  => 'CASH-DUP-2',
            'payment_mode'  => 'cash',
            'description'   => 'Cash deposit 300',
            'status'        => 'pending',
        ]);

        $copyB1 = CentreWalletTransaction::find($txnB->id);
        $copyB2 = CentreWalletTransaction::find($txnB->id);

        $controller->approveTransaction(Request::create('/admin/wallet/approve', 'POST'), $copyB1);
        $rejRes = $controller->rejectTransaction(Request::create('/admin/wallet/reject', 'POST', ['reason' => 'Duplicate']), $copyB2);

        $this->assertEquals(800.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals('approved', $txnB->fresh()->status);
        $this->assertEquals(0, AuditLog::where('action', 'wallet_recharge_rejected')->where('auditable_id', $txnB->id)->count());
        $this->assertStringContainsString('Only pending', (string) $rejRes->getSession()->get('error'));
    }

    public function test_bug3_frozen_wallet_blocks_chargeable_admission_without_debit(): void
    {
        $ctx = $this->makeContext('B3');
        Setting::set('coin_rate_inr', '1');
        Setting::set('franchise_admission_commission', '200');
        Setting::set('coin_cost_admission', '0');

        $ctx['wallet']->update(['balance' => 500, 'status' => 'frozen']);

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Frozen Test Student',
            'father_name' => 'Father', 'dob' => '2004-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-FRZ-' . rand(100, 999), 'registration_no' => 'RG-FRZ-' . rand(100, 999),
            'status' => 'enrolled',
        ]);

        $admission = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-FRZ-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);

        $threw = false;
        try {
            WalletService::processAdmissionFeeDeduction($admission, true);
        } catch (\RuntimeException $e) {
            $threw = true;
            $this->assertStringContainsString('frozen', strtolower($e->getMessage()));
        }

        $this->assertTrue($threw);
        $this->assertEquals(500.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(0, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());
        $this->assertFalse((bool) $admission->fresh()->commission_credited);
    }

    public function test_bug4_course_specific_override_allows_affordable_admission_on_create_and_store(): void
    {
        $ctx = $this->makeContext('B4');
        Setting::set('coin_rate_inr', '1');
        Setting::set('franchise_admission_commission', '200');
        Setting::set('coin_cost_admission', '0');

        // Wallet = 150 Coins (< global 200, >= course override 100)
        $ctx['wallet']->update(['balance' => 150, 'total_credited' => 150]);

        FranchiseCourseFee::create([
            'centre_id'     => $ctx['centre']->id,
            'course_id'     => $ctx['course']->id,
            'admission_fee' => 100,
        ]);

        $createResp = $this->actingAs($ctx['centreUser'])->get(route('centre.students.create'));
        $createResp->assertStatus(200);
        // Must pass per-course required coins and render enabled submit button capability
        $createResp->assertSee('data-required-coins="100"', false);
        $createResp->assertSee('id="admission_submit_btn"', false);

        $mobile = '98' . rand(10000000, 99999999);
        $storeResp = $this->actingAs($ctx['centreUser'])->post(route('centre.students.store'), [
            'full_name'       => 'Course Override Student',
            'father_name'     => 'Father Name',
            'dob'             => '2003-05-10',
            'gender'          => 'male',
            'mobile'          => $mobile,
            'state_id'        => $ctx['state']->id,
            'district_id'     => $ctx['district']->id,
            'city'            => 'New Delhi',
            'address'         => 'Test Street',
            'pincode'         => '110001',
            'course_id'       => $ctx['course']->id,
            'course_fee'      => 5000,
            'discount_amount' => 0,
        ]);

        $storeResp->assertRedirect();
        $this->assertEquals(50.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(1, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());
        $this->assertEquals(100.0, (float) CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->value('amount'));
    }

    public function test_bug5_coin_rate_conversion_applied_consistently_on_admission_at_1_and_2_inr_per_coin(): void
    {
        $ctx = $this->makeContext('B5');
        Setting::set('coin_cost_admission', '0');

        FranchiseCourseFee::create([
            'centre_id'     => $ctx['centre']->id,
            'course_id'     => $ctx['course']->id,
            'admission_fee' => 100, // ₹100 INR fee
        ]);

        $ctx['wallet']->update(['balance' => 200, 'total_credited' => 200]);

        $student1 = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Rate 1 Student',
            'father_name' => 'Father', 'dob' => '2004-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-R1-' . rand(100, 999), 'registration_no' => 'RG-R1-' . rand(100, 999),
            'status' => 'enrolled',
        ]);
        $adm1 = Admission::create([
            'student_id' => $student1->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-R1-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);

        // Rate ₹1 / Coin -> ₹100 = 100 Coins (200 -> 100)
        Setting::set('coin_rate_inr', '1');
        $this->assertEquals(100.0, WalletService::getRequiredAdmissionCoins($ctx['centre']->id, $ctx['course']->id));
        WalletService::processAdmissionFeeDeduction($adm1, true);
        $this->assertEquals(100.0, (float) $ctx['wallet']->fresh()->balance);

        // Rate ₹2 / Coin -> ₹100 = 50 Coins (100 -> 50)
        Setting::set('coin_rate_inr', '2');
        $this->assertEquals(50.0, WalletService::getRequiredAdmissionCoins($ctx['centre']->id, $ctx['course']->id));

        $adm2 = Admission::create([
            'student_id' => $student1->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-R2-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);
        WalletService::processAdmissionFeeDeduction($adm2, true);
        $this->assertEquals(50.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(50.0, (float) $adm2->fresh()->commission_amount);
    }

    public function test_bug6_coin_rules_admission_exam_certificate_and_zero_cost_idempotency(): void
    {
        $ctx = $this->makeContext('B6');
        Setting::set('coin_rate_inr', '1');
        Setting::set('franchise_admission_commission', '200');
        $ctx['wallet']->update(['balance' => 300, 'total_credited' => 300]);

        // 1. Admin sets optional Coin Rules: admission=40, exam=20, certificate=30
        $this->actingAs($ctx['adminUser'])->post(route('admin.wallet.coin-rules'), [
            'coin_rate_inr'         => 1,
            'coin_cost_admission'   => 40,
            'coin_cost_exam'        => 20,
            'coin_cost_certificate' => 30,
        ])->assertRedirect();

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Coin Rules Student',
            'father_name' => 'Father', 'dob' => '2004-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-CR-' . rand(100, 999), 'registration_no' => 'RG-CR-' . rand(100, 999),
            'status' => 'enrolled',
        ]);
        $adm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-CR-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);

        // Admission debits ONLY 40 Coins (no second debit on top of franchise_admission_commission)
        WalletService::processAdmissionFeeDeduction($adm, true);
        $this->assertEquals(260.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(1, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());

        // Exam + Certificate issuance debits 20 + 30 = 50 Coins (260 -> 210)
        $subject = CourseSubject::create([
            'course_id' => $ctx['course']->id, 'subject_code' => 'CR1', 'subject_name' => 'Core',
            'theory_max' => 80, 'practical_max' => 20, 'viva_max' => 0, 'total_max' => 100, 'min_pass_marks' => 40,
        ]);
        $exam = Exam::create([
            'course_id' => $ctx['course']->id, 'exam_title' => 'Coin Rule Exam', 'exam_code' => 'CRE-' . rand(100, 999),
            'session_name' => '2026', 'exam_date' => now()->toDateString(), 'status' => 'published',
        ]);

        $this->actingAs($ctx['centreUser'])->post(route('centre.exams.marks.store', $exam->id), [
            'student_id' => $student->id,
            'subjects'   => [['id' => $subject->id, 'theory_obtained' => 70, 'practical_obtained' => 15, 'viva_obtained' => 0]],
        ])->assertRedirect();

        $this->assertEquals(210.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(3, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());

        // Editing / retrying marks for the same student+exam must NOT repeat-debit
        $this->actingAs($ctx['centreUser'])->post(route('centre.exams.marks.store', $exam->id), [
            'student_id' => $student->id,
            'subjects'   => [['id' => $subject->id, 'theory_obtained' => 75, 'practical_obtained' => 15, 'viva_obtained' => 0]],
        ])->assertRedirect();

        $this->assertEquals(210.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(3, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());

        // Zero-cost setting: exam=0, certificate=0 -> 0 debits and 0 new ledger rows
        Setting::set('coin_cost_exam', '0');
        Setting::set('coin_cost_certificate', '0');
        $exam2 = Exam::create([
            'course_id' => $ctx['course']->id, 'exam_title' => 'Zero Cost Exam', 'exam_code' => 'ZCE-' . rand(100, 999),
            'session_name' => '2026', 'exam_date' => now()->toDateString(), 'status' => 'published',
        ]);
        $this->actingAs($ctx['centreUser'])->post(route('centre.exams.marks.store', $exam2->id), [
            'student_id' => $student->id,
            'subjects'   => [['id' => $subject->id, 'theory_obtained' => 65, 'practical_obtained' => 15, 'viva_obtained' => 0]],
        ])->assertRedirect();

        $this->assertEquals(210.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(3, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());
    }

    public function test_store_certificate_rolls_back_new_exam_result_on_insufficient_coins_and_preserves_existing_result(): void
    {
        $ctx = $this->makeContext('CERT_RB');
        Setting::set('coin_rate_inr', '1');
        Setting::set('coin_cost_certificate', '30');
        $ctx['wallet']->update(['balance' => 0]);

        $student = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Rollback Cert Student',
            'father_name' => 'Father', 'dob' => '2004-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-RB-' . rand(100, 999), 'registration_no' => 'RG-RB-' . rand(100, 999),
            'status' => 'enrolled',
        ]);
        Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-RB-' . rand(1000, 9999), 'admission_date' => now()->subMonths(6)->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 5000, 'status' => 'active',
        ]);

        // 1. Direct issuance with 0 Coins -> fails, rolls back ExamResult, Marksheet, Certificate
        $failResp = $this->actingAs($ctx['centreUser'])->post(route('centre.downloads.student-certificates.store'), [
            'student_id' => $student->id,
            'course_id'  => $ctx['course']->id,
            'percentage' => 80,
        ]);
        $failResp->assertRedirect();
        $this->assertNotEmpty($failResp->getSession()->get('error'));
        $this->assertEquals(0, \App\Models\ExamResult::where('student_id', $student->id)->count());
        $this->assertEquals(0, \App\Models\Certificate::where('student_id', $student->id)->count());
        $this->assertEquals(0, \App\Models\Marksheet::where('student_id', $student->id)->count());
        $this->assertEquals(0.0, (float) $ctx['wallet']->fresh()->balance);

        // 2. Top-up 50 Coins, then retry direct issuance -> 1 ExamResult, 1 Certificate, 1 debit (50 -> 20)
        $ctx['wallet']->update(['balance' => 50, 'total_credited' => 50]);
        $okResp = $this->actingAs($ctx['centreUser'])->post(route('centre.downloads.student-certificates.store'), [
            'student_id' => $student->id,
            'course_id'  => $ctx['course']->id,
            'percentage' => 80,
        ]);
        $okResp->assertRedirect();
        $this->assertEquals(1, \App\Models\ExamResult::where('student_id', $student->id)->count());
        $this->assertEquals(1, \App\Models\Certificate::where('student_id', $student->id)->count());
        $this->assertEquals(20.0, (float) $ctx['wallet']->fresh()->balance);
        $this->assertEquals(1, CentreWalletTransaction::where('centre_id', $ctx['centre']->id)->where('type', 'debit')->count());

        // 3. Existing ExamResult with 0 Coins -> fails without deleting existing ExamResult
        $student2 = Student::create([
            'centre_id' => $ctx['centre']->id, 'full_name' => 'Existing Result Student',
            'father_name' => 'Father', 'dob' => '2004-01-01', 'gender' => 'male',
            'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'roll_no' => 'RN-EX-' . rand(100, 999), 'registration_no' => 'RG-EX-' . rand(100, 999),
            'status' => 'enrolled',
        ]);
        $exam = Exam::create([
            'course_id' => $ctx['course']->id, 'exam_title' => 'Existing Exam', 'exam_code' => 'EXR-' . rand(100, 999),
            'session_name' => '2026', 'exam_date' => now()->toDateString(), 'status' => 'published',
        ]);
        $existingResult = \App\Models\ExamResult::create([
            'exam_id' => $exam->id, 'student_id' => $student2->id, 'centre_id' => $ctx['centre']->id,
            'course_id' => $ctx['course']->id, 'total_marks_obtained' => 80, 'total_max_marks' => 100,
            'percentage' => 80, 'grade' => 'A', 'result_status' => 'passed',
        ]);
        $ctx['wallet']->update(['balance' => 10]); // < 30

        $failExisting = $this->actingAs($ctx['centreUser'])->post(route('centre.downloads.student-certificates.store'), [
            'student_id'     => $student2->id,
            'exam_result_id' => $existingResult->id,
        ]);
        $failExisting->assertRedirect();
        $this->assertNotNull(\App\Models\ExamResult::find($existingResult->id));
        $this->assertEquals(0, \App\Models\Certificate::where('student_id', $student2->id)->count());
    }

    public function test_zero_charge_course_allows_admission_with_frozen_wallet_while_positive_charge_stays_blocked(): void
    {
        $ctx = $this->makeContext('FRZ_ZERO');
        Setting::set('coin_rate_inr', '1');
        Setting::set('franchise_admission_commission', '200');
        Setting::set('coin_cost_admission', '0');

        // Frozen wallet with 500 Coins
        $ctx['wallet']->update(['balance' => 500, 'status' => 'frozen']);

        // Course 1 = 0 Coins override; Course 2 = 100 Coins override
        FranchiseCourseFee::create([
            'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id, 'admission_fee' => 0,
        ]);
        $paidCourse = Course::create([
            'category_id' => $ctx['category']->id, 'course_code' => 'CWP-' . rand(100, 999),
            'course_name' => 'Paid Course', 'slug' => 'paid-course-' . uniqid(),
            'duration' => '6 Months', 'duration_months' => 6, 'eligibility' => '10th Pass',
            'course_fee' => 5000, 'default_course_fee' => 5000, 'status' => true,
        ]);
        FranchiseCourseFee::create([
            'centre_id' => $ctx['centre']->id, 'course_id' => $paidCourse->id, 'admission_fee' => 100,
        ]);

        // Create page with 0-coin course preselected -> form enabled & JS matches backend rule
        $createResp = $this->actingAs($ctx['centreUser'])->get(route('centre.students.create', ['course_id' => $ctx['course']->id]));
        $createResp->assertStatus(200);
        $createResp->assertSee('data-required-coins="0"', false);
        $createResp->assertSee('const sufficient = (requiredCoins <= 0) || (!isWalletFrozen && walletBalance >= requiredCoins);', false);
        $createResp->assertDontSee('disabled >', false);

        // Zero-charge admission succeeds even with frozen wallet
        $okResp = $this->actingAs($ctx['centreUser'])->post(route('centre.students.store'), [
            'full_name' => 'Zero Charge Student', 'father_name' => 'Father', 'dob' => '2003-01-01',
            'gender' => 'male', 'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'course_id' => $ctx['course']->id, 'course_fee' => 5000, 'discount_amount' => 0,
        ]);
        $okResp->assertRedirect();
        $this->assertEquals(1, Student::where('centre_id', $ctx['centre']->id)->count());
        $this->assertEquals(500.0, (float) $ctx['wallet']->fresh()->balance);

        // Positive-charge admission (100 Coins) stays blocked on frozen wallet
        $blockedResp = $this->actingAs($ctx['centreUser'])->post(route('centre.students.store'), [
            'full_name' => 'Paid Charge Student', 'father_name' => 'Father', 'dob' => '2003-01-01',
            'gender' => 'male', 'mobile' => '98' . rand(10000000, 99999999), 'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id, 'city' => 'New Delhi', 'address' => 'Addr', 'pincode' => '110001',
            'course_id' => $paidCourse->id, 'course_fee' => 5000, 'discount_amount' => 0,
        ]);
        $blockedResp->assertRedirect();
        $this->assertStringContainsString('frozen', strtolower((string) $blockedResp->getSession()->get('error')));
        $this->assertEquals(1, Student::where('centre_id', $ctx['centre']->id)->count());
        $this->assertEquals(500.0, (float) $ctx['wallet']->fresh()->balance);
    }
}
