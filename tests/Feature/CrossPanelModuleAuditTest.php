<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AssignmentSubmission;
use App\Models\Centre;
use App\Models\Course;
use App\Models\District;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\FeePayment;
use App\Models\State;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CrossPanelModuleAuditTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_cross_panel_workflows_and_ui_actions(): void
    {
        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'Central Delhi', 'status' => true]);

        $owner = User::factory()->create(['role' => 'franchise_owner', 'is_active' => true]);
        $centre1 = Centre::create([
            'user_id' => $owner->id, 'centre_code' => 'BSN-CP1', 'centre_name' => 'Branch One',
            'director_name' => 'Owner', 'email' => 'b1@bharatskillnova.com', 'mobile' => '9811100101',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Addr 1', 'pincode' => '110001',
            'affiliation_date' => now()->toDateString(), 'valid_upto' => now()->addYear()->toDateString(), 'status' => 'active',
        ]);
        $centre2 = Centre::create([
            'user_id' => $owner->id, 'centre_code' => 'BSN-CP2', 'centre_name' => 'Branch Two',
            'director_name' => 'Owner', 'email' => 'b2@bharatskillnova.com', 'mobile' => '9811100102',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Addr 2', 'pincode' => '110002',
            'affiliation_date' => now()->toDateString(), 'valid_upto' => now()->addYear()->toDateString(), 'status' => 'active',
        ]);
        $owner->update(['centre_id' => $centre1->id]);

        // 1. Franchise Owner Multi-Branch Selector
        $this->actingAs($owner)->get('/franchise-owner/dashboard?centre_id=' . $centre2->id)
            ->assertStatus(200)
            ->assertSee('Branch Two')
            ->assertSee('BSN-CP2');

        $academyAdmin = User::factory()->create(['role' => 'centre', 'centre_id' => $centre1->id, 'is_active' => true]);
        $faculty = User::factory()->create(['role' => 'staff', 'centre_id' => $centre1->id, 'is_active' => true]);
        $examController = User::factory()->create(['role' => 'exam_controller', 'is_active' => true]);
        $supportAgent = User::factory()->create(['role' => 'support', 'is_active' => true]);
        $studentUser = User::factory()->create(['role' => 'student', 'centre_id' => $centre1->id, 'is_active' => true]);

        $course = Course::create([
            'course_code' => 'CP-DCA', 'course_name' => 'DCA Cross Panel', 'short_name' => 'DCA',
            'slug' => 'dca-cross-panel', 'eligibility' => '10th', 'duration' => '6 Months', 'course_fee' => 10000, 'status' => true,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id, 'centre_id' => $centre1->id,
            'registration_no' => 'BSN-CP-S1', 'roll_no' => 'BSN-CP-R1',
            'full_name' => 'Meena Kumari', 'father_name' => 'Sohan Lal',
            'gender' => 'female', 'dob' => '2003-01-01', 'mobile' => '9811100999',
            'email' => 'meena@example.com', 'state_id' => $state->id, 'district_id' => $district->id,
            'city' => 'Delhi', 'pincode' => '110001', 'address' => 'Street 1', 'status' => 'enrolled',
        ]);

        $admission = Admission::create([
            'student_id' => $student->id, 'centre_id' => $centre1->id, 'course_id' => $course->id,
            'admission_no' => 'ADM-CP-1', 'admission_date' => now()->toDateString(),
            'course_fee' => 10000, 'discount' => 0, 'net_fee' => 10000, 'total_paid' => 0, 'status' => 'active',
        ]);

        // 2. Academy Admin collects Partial Fee -> Student sees Receipt & Updated Balance
        $this->actingAs($academyAdmin)->post('/centre/fees', [
            'admission_id' => $admission->id,
            'amount'       => 4000,
            'payment_mode' => 'cash',
            'payment_date' => now()->toDateString(),
        ])->assertRedirect();

        $payment = FeePayment::where('admission_id', $admission->id)->firstOrFail();
        $this->assertEquals(4000.00, (float) $admission->fresh()->total_paid);

        $this->actingAs($studentUser)->get('/student/fees')
            ->assertStatus(200)
            ->assertSee('4,000.00')
            ->assertSee('6,000.00');
        $this->actingAs($studentUser)->get("/student/fees/receipts/{$payment->id}")
            ->assertStatus(200)
            ->assertSee($payment->receipt_no);

        // 3. Faculty Assignment -> Student Submits from UI -> Faculty Grades -> Student Sees Score & Feedback
        $this->actingAs($faculty)->post('/faculty/materials', [
            'title'         => 'Excel Pivot Table Lab',
            'course_id'     => $course->id,
            'material_type' => 'assignment',
            'due_date'      => now()->addDays(5)->toDateString(),
            'status'        => 1,
        ])->assertRedirect();

        $assignment = StudyMaterial::where('title', 'Excel Pivot Table Lab')->firstOrFail();
        $this->actingAs($studentUser)->get('/student/study-materials')
            ->assertStatus(200)
            ->assertSee('Submit Assignment');

        $this->actingAs($studentUser)->post("/student/assignments/{$assignment->id}/submit", [
            'submission_text' => 'Completed pivot table summary.',
        ])->assertRedirect();

        $sub = AssignmentSubmission::where('study_material_id', $assignment->id)->firstOrFail();
        $this->actingAs($faculty)->post("/faculty/assignments/{$sub->id}/grade", [
            'marks'    => 95,
            'feedback' => 'Excellent pivot summary!',
        ])->assertRedirect();

        $this->actingAs($studentUser)->get('/student/study-materials')
            ->assertStatus(200)
            ->assertSee('95.00')
            ->assertSee('Excellent pivot summary!');

        // 4. Exam Controller Publishes Exam -> Student Views Marksheet
        $exam = Exam::create([
            'course_id' => $course->id, 'exam_title' => 'DCA Term Exam', 'exam_code' => 'EXM-CP1',
            'session_name' => '2026-2027', 'exam_date' => now()->toDateString(),
            'start_time' => '10:00:00', 'end_time' => '12:00:00',
            'total_marks' => 100, 'passing_marks' => 40, 'status' => 'scheduled',
        ]);
        $result = ExamResult::create([
            'exam_id' => $exam->id, 'student_id' => $student->id, 'centre_id' => $centre1->id, 'course_id' => $course->id,
            'total_marks_obtained' => 88, 'total_max_marks' => 100, 'percentage' => 88,
            'grade' => 'A+', 'result_status' => 'passed',
        ]);

        // Before publish: blocked
        $this->actingAs($studentUser)->get("/student/results/{$result->id}/marksheet")->assertStatus(403);
        // Exam Controller publishes
        $this->actingAs($examController)->post("/exam-controller/exams/{$exam->id}/publish")->assertRedirect();
        // After publish: visible
        $this->actingAs($studentUser)->get("/student/results/{$result->id}/marksheet")->assertStatus(200)->assertSee('Meena Kumari');

        // 5. Student Ticket -> Support Queue -> Reply -> Student Sees Reply -> Close
        $this->actingAs($studentUser)->post('/student/support', [
            'subject'     => 'Need ID Card Reissue',
            'category'    => 'technical',
            'priority'    => 'medium',
            'description' => 'Photo alignment issue on ID card.',
        ])->assertRedirect();

        $ticket = SupportTicket::where('subject', 'Need ID Card Reissue')->firstOrFail();
        $this->actingAs($supportAgent)->get('/support-desk/dashboard')->assertStatus(200)->assertSee('Need ID Card Reissue');

        $this->actingAs($supportAgent)->post("/admin/support/{$ticket->id}/reply", [
            'message' => 'Your ID card photo has been updated. Please re-download.',
        ])->assertRedirect();

        $this->actingAs($studentUser)->get("/student/support/{$ticket->id}")
            ->assertStatus(200)
            ->assertSee('Your ID card photo has been updated.');

        $this->actingAs($supportAgent)->post("/admin/support/{$ticket->id}/status", [
            'status' => 'closed',
        ])->assertRedirect();
        $this->assertEquals('closed', $ticket->fresh()->status);
    }
}
