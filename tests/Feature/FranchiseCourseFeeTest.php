<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\Course;
use App\Models\FranchiseCourseFee;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FranchiseCourseFeeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_three_level_fee_priority_and_admin_ui(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $centre = Centre::first();
        $course = Course::first();
        $this->assertNotNull($admin);
        $this->assertNotNull($centre);
        $this->assertNotNull($course);

        // Clear any existing fee for clean test
        $course->update(['franchise_registration_fee' => null]);
        FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->delete();

        $globalDefault = (float) Setting::get('franchise_admission_commission', 200.00);

        // Level 3: Global Default
        $this->assertEquals($globalDefault, WalletService::getRequiredAdmissionFee($centre->id, $course->id));

        // Level 2: Course-wise Default via Admin Panel
        $this->actingAs($admin)->post('/admin/franchise-fees/courses', [
            'course_fees' => [$course->id => 350],
        ])->assertStatus(302);
        $this->assertEquals(350.0, WalletService::getRequiredAdmissionFee($centre->id, $course->id));

        // Level 1: Franchise + Course Override via Admin Panel
        $this->actingAs($admin)->post('/admin/franchise-fees/overrides', [
            'centre_id'     => $centre->id,
            'course_id'     => $course->id,
            'admission_fee' => 175,
        ])->assertStatus(302);
        $this->assertEquals(175.0, WalletService::getRequiredAdmissionFee($centre->id, $course->id));

        // Admin page & Settings link render cleanly
        $this->actingAs($admin)->get('/admin/franchise-fees')->assertStatus(200)->assertSee('175.00', false);
        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200)->assertSee('Setup Course-wise', false);

        // Remove override -> falls back to Course Default (350)
        $ov = FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->first();
        $this->actingAs($admin)->delete("/admin/franchise-fees/overrides/{$ov->id}")->assertStatus(302);
        $this->assertEquals(350.0, WalletService::getRequiredAdmissionFee($centre->id, $course->id));
    }
}
