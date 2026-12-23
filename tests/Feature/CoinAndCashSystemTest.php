<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\CentreWalletTransaction;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\CoinService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CoinAndCashSystemTest extends TestCase
{
    use DatabaseTransactions;

    public function test_online_payment_is_disabled_and_cash_coin_screens_render(): void
    {
        Setting::set('online_payment_enabled', '0');

        $this->get('/online-payment')
            ->assertStatus(200)
            ->assertSee('Cash Payment');

        $this->post('/online-payment/process', [
            'payer_name' => 'Test User',
            'payer_mobile' => '9876543210',
            'purpose' => 'Tuition Fee',
            'amount' => 1000,
            'payment_method' => 'UPI',
        ])->assertRedirect(route('payment.index'));

        $state = \App\Models\State::first() ?? \App\Models\State::create(['name' => 'Bihar', 'code' => 'BR']);
        $district = \App\Models\District::first() ?? \App\Models\District::create(['state_id' => $state->id, 'name' => 'Patna']);
        $centre = Centre::first() ?? Centre::create([
            'centre_code' => 'COIN-C1',
            'centre_name' => 'Coin Test Academy',
            'director_name' => 'Coin Director 1',
            'email' => 'coinc1@bharatskillnova.com',
            'mobile' => '9876543200',
            'address' => 'Main Road',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Patna',
            'pincode' => '800001',
            'affiliation_date' => now()->toDateString(),
            'affiliation_expiry' => now()->addYear()->toDateString(),
            'status' => 'active',
        ]);

        $centreUser = User::create([
            'name' => 'Coin Centre Admin',
            'email' => 'coincentreadmin@bharatskillnova.com',
            'password' => Hash::make('12345678'),
            'role' => 'centre',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);

        $this->actingAs($centreUser)
            ->get(route('centre.wallet.topup'))
            ->assertStatus(200)
            ->assertSee('Request Academy Coins (Cash Mode)');

        $this->actingAs($centreUser)
            ->postJson(route('centre.wallet.recharge.initiate'), ['amount' => 1000])
            ->assertStatus(422);
    }

    public function test_cash_coin_request_approval_and_student_fee_coin_reward(): void
    {
        Setting::set('online_payment_enabled', '0');
        Setting::set('coin_rate_inr', '1');

        $state = \App\Models\State::first() ?? \App\Models\State::create(['name' => 'Bihar', 'code' => 'BR']);
        $district = \App\Models\District::first() ?? \App\Models\District::create(['state_id' => $state->id, 'name' => 'Patna']);
        $centre = Centre::first() ?? Centre::create([
            'centre_code' => 'COIN-C2',
            'centre_name' => 'Coin Test Academy 2',
            'director_name' => 'Coin Director 2',
            'email' => 'coinc2@bharatskillnova.com',
            'mobile' => '9876543201',
            'address' => 'Main Road',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Patna',
            'pincode' => '800001',
            'affiliation_date' => now()->toDateString(),
            'affiliation_expiry' => now()->addYear()->toDateString(),
            'status' => 'active',
        ]);

        $wallet = CoinService::getOrCreateWallet($centre);
        $initialBalance = (float) $wallet->balance;

        $centreUser = User::create([
            'name' => 'Coin Centre User',
            'email' => 'coincentre2@bharatskillnova.com',
            'password' => Hash::make('12345678'),
            'role' => 'centre',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);

        $superAdmin = User::create([
            'name' => 'Coin Super Admin',
            'email' => 'coinsuper@bharatskillnova.com',
            'password' => Hash::make('12345678'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // 1. Academy submits Cash Coin Request for 1500
        $this->actingAs($centreUser)
            ->post(route('centre.wallet.topup.store'), [
                'amount' => 1500,
                'payment_mode' => 'cash',
                'reference_no' => 'CASH-SLIP-9001',
                'notes' => 'Cash deposited at Head Office',
            ])
            ->assertRedirect(route('centre.wallet.index'));

        $txn = CentreWalletTransaction::where('reference_no', 'CASH-SLIP-9001')->firstOrFail();
        $this->assertSame('pending', $txn->status);

        // 2. Super Admin approves Cash Coin Request
        $this->actingAs($superAdmin)
            ->post(route('admin.wallet.transactions.approve', $txn))
            ->assertRedirect();

        $wallet->refresh();
        $this->assertEquals($initialBalance + 1500.0, (float) $wallet->balance);

        // 3. Super Admin updates Coin Rules
        $this->actingAs($superAdmin)
            ->post(route('admin.wallet.coin-rules'), [
                'coin_rate_inr' => 1,
                'coin_cost_admission' => 50,
                'coin_cost_certificate' => 100,
                'coin_cost_exam' => 25,
            ])
            ->assertRedirect();

        $this->assertSame(50, CoinService::getCoinCosts()['admission']);

        // 4. Academy collects Cash Fee -> Student earns 1 Skill Coin per Rs.100
        $cat = CourseCategory::first() ?? CourseCategory::create([
            'name' => 'Coin Test Cat',
            'slug' => 'coin-test-cat',
            'status' => true,
        ]);
        $course = Course::first() ?? Course::create([
            'category_id' => $cat->id,
            'course_code' => 'COIN-CRS',
            'course_name' => 'Coin Course',
            'slug' => 'coin-course',
            'duration' => '6 Months',
            'eligibility' => '10th Pass',
            'status' => true,
        ]);
        $student = Student::create([
            'centre_id' => $centre->id,
            'full_name' => 'Coin Student',
            'father_name' => 'Father',
            'dob' => '2004-05-10',
            'gender' => 'male',
            'mobile' => '9876500111',
            'email' => 'coinstudent@bharatskillnova.com',
            'address' => 'Main Road',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Patna',
            'pincode' => '800001',
            'registration_no' => 'REG-COIN-001',
            'roll_no' => 'ROLL-COIN-001',
            'status' => true,
            'coin_balance' => 0,
        ]);
        $admission = Admission::create([
            'centre_id' => $centre->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-COIN-001',
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'discount' => 0,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($centreUser)
            ->post(route('centre.fees.store'), [
                'admission_id' => $admission->id,
                'amount' => 1200,
                'payment_mode' => 'cash',
                'notes' => 'Cash fee received at counter',
            ])
            ->assertRedirect();

        $student->refresh();
        $this->assertSame(12, (int) $student->coin_balance);

        // 4. Student logs in and views Skill Coins Wallet (/student/coins) with 1 Coin = ₹1 value & Earn history
        $studentUser = User::create([
            'name' => $student->full_name,
            'email' => 'studentcoin@bharatskillnova.com',
            'password' => Hash::make('12345678'),
            'role' => 'student',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);
        $student->update(['user_id' => $studentUser->id]);

        $this->actingAs($studentUser)
            ->get(route('student.coins'))
            ->assertOk()
            ->assertSee('1 Coin = ₹1')
            ->assertSee('12')
            ->assertSee('₹12.00')
            ->assertSee('Earned');

        // 5. Student redeems 10 Coins (₹10.00 at 1:1) toward pending course fee
        $this->actingAs($studentUser)
            ->post(route('student.coins.redeem'), ['coins' => 10])
            ->assertRedirect(route('student.coins'))
            ->assertSessionHas('success');

        $student->refresh();
        $admission->refresh();
        $this->assertSame(2, (int) $student->coin_balance);
        $this->assertEquals(1210.00, (float) $admission->total_paid);

        $this->assertDatabaseHas('student_coin_transactions', [
            'student_id' => $student->id,
            'type' => 'earn',
            'coins' => 12,
            'rupee_value' => 12.00,
        ]);
        $this->assertDatabaseHas('student_coin_transactions', [
            'student_id' => $student->id,
            'type' => 'use',
            'coins' => 10,
            'rupee_value' => 10.00,
            'balance_after' => 2,
        ]);

        // 6. Student Coin Wallet now shows Used history and updated 2 Coins (₹2.00) balance
        $this->actingAs($studentUser)
            ->get(route('student.coins'))
            ->assertOk()
            ->assertSee('Used')
            ->assertSee('₹2.00');
    }
}
