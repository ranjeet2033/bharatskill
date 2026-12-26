<?php

namespace Tests\Feature;

use App\Models\Centre;
use App\Models\Course;
use App\Models\FranchiseCourseFee;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FranchiseOverrideUpdateTest extends TestCase
{
    use DatabaseTransactions;

    public function test_add_update_and_delete_franchise_course_override(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $centre = Centre::first();
        $course = Course::first();

        // 1. ADD override (₹180)
        $this->actingAs($admin)->post('/admin/franchise-fees/overrides', [
            'centre_id'     => $centre->id,
            'course_id'     => $course->id,
            'admission_fee' => 180,
        ])->assertStatus(302)->assertSessionHas('success');

        $this->assertEquals(180.0, WalletService::getRequiredAdmissionFee($centre->id, $course->id));
        $this->assertEquals(1, FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->count());

        // 2. UPDATE same franchise + course override (₹125) — must NOT create duplicate row
        $this->actingAs($admin)->post('/admin/franchise-fees/overrides', [
            'centre_id'     => $centre->id,
            'course_id'     => $course->id,
            'admission_fee' => 125,
        ])->assertStatus(302)->assertSessionHas('success');

        $this->assertEquals(125.0, WalletService::getRequiredAdmissionFee($centre->id, $course->id));
        $this->assertEquals(1, FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->count());

        // 3. Visible on Admin page with updated amount
        $this->actingAs($admin)->get('/admin/franchise-fees')
            ->assertStatus(200)
            ->assertSee('125.00', false)
            ->assertDontSee('180.00', false);

        // 4. DELETE override
        $ov = FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->first();
        $this->actingAs($admin)->delete("/admin/franchise-fees/overrides/{$ov->id}")
            ->assertStatus(302)->assertSessionHas('success');
        $this->assertEquals(0, FranchiseCourseFee::where('centre_id', $centre->id)->where('course_id', $course->id)->count());
    }
}
