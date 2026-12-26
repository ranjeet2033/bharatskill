<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\Course;
use App\Models\FranchiseCourseFee;
use App\Models\Setting;
use App\Models\Student;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RealWalletDeductionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_actual_wallet_deduction_for_all_three_priority_levels(): void
    {
        $centre = Centre::first();
        $course = Course::first();
        $student = Student::first();
        $this->assertNotNull($centre);
        $this->assertNotNull($course);
        $this->assertNotNull($student);

        // Start wallet with ₹1000
        $wallet = CentreWallet::firstOrCreate(['centre_id' => $centre->id]);
        $wallet->update(['balance' => 1000.00, 'total_debited' => 0.00]);

        $globalDefault = (float) Setting::get('franchise_admission_commission', 200.00);

        // 1. Global Default deduction
        $course->update(['franchise_registration_fee' => null]);
        FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->delete();
        $adm1 = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-W1-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);
        WalletService::processAdmissionFeeDeduction($adm1, true);
        $wallet->refresh();
        $this->assertEquals(1000.00 - $globalDefault, (float) $wallet->balance);

        // 2. Course Default deduction (₹350)
        $course->update(['franchise_registration_fee' => 350.00]);
        $adm2 = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-W2-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);
        WalletService::processAdmissionFeeDeduction($adm2, true);
        $wallet->refresh();
        $this->assertEquals(1000.00 - $globalDefault - 350.00, (float) $wallet->balance);

        // 3. Franchise + Course Override deduction (₹175)
        FranchiseCourseFee::create([
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_fee' => 175.00,
        ]);
        $adm3 = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-W3-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);
        WalletService::processAdmissionFeeDeduction($adm3, true);
        $wallet->refresh();
        $this->assertEquals(1000.00 - $globalDefault - 350.00 - 175.00, (float) $wallet->balance);

        // 4. Insufficient balance MUST throw and not deduct
        $wallet->update(['balance' => 50.00]);
        $adm4 = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-W4-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);
        $threw = false;
        try {
            WalletService::processAdmissionFeeDeduction($adm4, true);
        } catch (\RuntimeException $e) {
            $threw = true;
        }
        $this->assertTrue($threw, 'Expected RuntimeException for insufficient balance');
        $this->assertEquals(50.00, (float) $wallet->fresh()->balance);
    }
}
