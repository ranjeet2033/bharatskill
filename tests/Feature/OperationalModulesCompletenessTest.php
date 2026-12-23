<?php

namespace Tests\Feature;

use App\Jobs\DispatchChannelNotificationJob;
use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\Course;
use App\Models\District;
use App\Models\FeePayment;
use App\Models\Notice;
use App\Models\Role;
use App\Models\State;
use App\Models\Student;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OperationalModulesCompletenessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cms_notice_public_reflection_support_lifecycle_and_filtered_report_exports(): void
    {
        Mail::fake();

        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $centre1 = Centre::create([
            'centre_code' => 'BSN-OPS-01', 'centre_name' => 'Ops Academy One', 'director_name' => 'Dir 1',
            'email' => 'ops1@bharatskillnova.com', 'mobile' => '9815000001',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'CP', 'pincode' => '110001', 'affiliation_date' => now()->toDateString(), 'status' => 'active',
        ]);
        $centre2 = Centre::create([
            'centre_code' => 'BSN-OPS-02', 'centre_name' => 'Ops Academy Two', 'director_name' => 'Dir 2',
            'email' => 'ops2@bharatskillnova.com', 'mobile' => '9815000002',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Dwarka', 'pincode' => '110075', 'affiliation_date' => now()->toDateString(), 'status' => 'active',
        ]);

        $saRole = Role::firstOrCreate(['name' => 'super_admin'], ['display_name' => 'Super Admin']);
        $supRole = Role::firstOrCreate(['name' => 'support'], ['display_name' => 'Support Officer']);
        $stuRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);

        $superAdmin = User::create([
            'name' => 'Super Admin', 'email' => 'sa.ops@bharatskillnova.com',
            'password' => Hash::make('Admin@123'), 'role' => 'super_admin', 'is_active' => true,
        ]);
        $superAdmin->roles()->sync([$saRole->id]);

        $supportUser = User::create([
            'name' => 'Support Agent', 'email' => 'sup.ops@bharatskillnova.com',
            'password' => Hash::make('Sup@123'), 'role' => 'support', 'is_active' => true,
        ]);
        $supportUser->roles()->sync([$supRole->id]);

        // 1. CMS: Super Admin creates Notice -> Reflected on Public /news-announcements
        $this->actingAs($superAdmin)->post('/admin/cms/notices', [
            'title'           => 'Annual SkillNova Scholarship 2026',
            'content'         => 'Applications open for all authorised academies.',
            'target_audience' => 'public',
            'published_at'    => now()->toDateString(),
            'status'          => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('notices', ['title' => 'Annual SkillNova Scholarship 2026']);
        $this->get('/news-announcements')
            ->assertOk()
            ->assertSee('Annual SkillNova Scholarship 2026');

        // 2. Support Ticket Lifecycle: Student creates -> Support replies & resolves -> Student views reply
        $stuUser = User::create([
            'name' => 'Meera Nair', 'email' => 'meera.ops@bharatskillnova.com',
            'password' => Hash::make('Stud@123'), 'role' => 'student', 'centre_id' => $centre1->id, 'is_active' => true,
        ]);
        $stuUser->roles()->sync([$stuRole->id]);

        $student1 = Student::create([
            'user_id' => $stuUser->id, 'centre_id' => $centre1->id,
            'registration_no' => 'BSN-OPS-S1', 'roll_no' => 'OPSS1',
            'full_name' => 'Meera Nair', 'father_name' => 'R. Nair', 'dob' => '2003-07-01',
            'gender' => 'female', 'mobile' => '9815000011', 'email' => 'meera.ops@bharatskillnova.com',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110001', 'address' => 'CP', 'status' => 'enrolled',
        ]);

        $this->actingAs($stuUser)->post('/student/support', [
            'subject'     => 'Certificate Spelling Correction',
            'category'    => 'Certificate & Verification',
            'priority'    => 'high',
            'description' => 'Please verify my father name spelling before certificate issue.',
        ])->assertRedirect();

        $ticket = SupportTicket::where('subject', 'Certificate Spelling Correction')->firstOrFail();

        $this->actingAs($supportUser)->post("/admin/support/{$ticket->id}/reply", [
            'message' => 'Your father name has been verified and queued for correction.',
        ])->assertRedirect();

        $this->actingAs($supportUser)->post("/admin/support/{$ticket->id}/status", [
            'status' => 'resolved',
        ])->assertRedirect();

        $this->assertEquals('resolved', $ticket->fresh()->status);

        $this->actingAs($stuUser)->get("/student/support/{$ticket->id}")
            ->assertOk()
            ->assertSee('Your father name has been verified and queued for correction.');

        // 3. Reports & Filtered Exports Consistency (Centre 1 vs Centre 2)
        $course = Course::create([
            'course_code' => 'DCA-OPS', 'course_name' => 'DCA Ops', 'short_name' => 'DCA',
            'slug' => 'dca-ops', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 6000, 'status' => true,
        ]);

        $stuUser2 = User::create([
            'name' => 'Vikram Rao', 'email' => 'vikram.ops@bharatskillnova.com',
            'password' => Hash::make('Stud@123'), 'role' => 'student', 'centre_id' => $centre2->id, 'is_active' => true,
        ]);
        $stuUser2->roles()->sync([$stuRole->id]);

        $student2 = Student::create([
            'user_id' => $stuUser2->id, 'centre_id' => $centre2->id,
            'registration_no' => 'BSN-OPS-S2', 'roll_no' => 'OPSS2',
            'full_name' => 'Vikram Rao', 'father_name' => 'S. Rao', 'dob' => '2003-08-01',
            'gender' => 'male', 'mobile' => '9815000012', 'email' => 'vikram.ops@bharatskillnova.com',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110075', 'address' => 'Dwarka', 'status' => 'enrolled',
        ]);

        $adm1 = Admission::create([
            'student_id' => $student1->id, 'centre_id' => $centre1->id, 'course_id' => $course->id,
            'admission_no' => 'ADM-OPS-1', 'admission_date' => now()->toDateString(),
            'course_fee' => 6000, 'discount' => 0, 'net_fee' => 6000, 'total_paid' => 2500, 'status' => 'active',
        ]);
        $adm2 = Admission::create([
            'student_id' => $student2->id, 'centre_id' => $centre2->id, 'course_id' => $course->id,
            'admission_no' => 'ADM-OPS-2', 'admission_date' => now()->toDateString(),
            'course_fee' => 6000, 'discount' => 0, 'net_fee' => 6000, 'total_paid' => 3500, 'status' => 'active',
        ]);

        FeePayment::create([
            'admission_id' => $adm1->id, 'student_id' => $student1->id, 'centre_id' => $centre1->id,
            'receipt_no' => 'RCP-OPS-1', 'amount' => 2500, 'payment_mode' => 'cash', 'payment_date' => now()->toDateString(),
        ]);
        FeePayment::create([
            'admission_id' => $adm2->id, 'student_id' => $student2->id, 'centre_id' => $centre2->id,
            'receipt_no' => 'RCP-OPS-2', 'amount' => 3500, 'payment_mode' => 'cash', 'payment_date' => now()->toDateString(),
        ]);

        // Filtered Student Report + CSV Export match
        $this->actingAs($superAdmin)->get("/admin/reports/students?centre_id={$centre1->id}")
            ->assertOk()
            ->assertSee('Meera Nair')
            ->assertDontSee('Vikram Rao');

        $csvStu = $this->actingAs($superAdmin)->get("/admin/reports/students/export?centre_id={$centre1->id}");
        $csvStu->assertOk();
        $csvStuContent = $csvStu->streamedContent();
        $this->assertStringContainsString('Meera Nair', $csvStuContent);
        $this->assertStringNotContainsString('Vikram Rao', $csvStuContent);

        // Filtered Fee Report + CSV Export match
        $csvFee = $this->actingAs($superAdmin)->get("/admin/reports/fees/export?centre_id={$centre1->id}");
        $csvFee->assertOk();
        $csvFeeContent = $csvFee->streamedContent();
        $this->assertStringContainsString('RCP-OPS-1', $csvFeeContent);
        $this->assertStringNotContainsString('RCP-OPS-2', $csvFeeContent);

        // 4. Notification Job & Audit Log Export
        (new DispatchChannelNotificationJob('email', 'meera.ops@bharatskillnova.com', 'Ticket Resolved', 'Your ticket is resolved.'))->handle();
        $this->actingAs($superAdmin)->get('/admin/audit-logs')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/audit-logs/export')->assertOk();
    }
}
