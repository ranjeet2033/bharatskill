<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AssignmentSubmission;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\Course;
use App\Models\District;
use App\Models\FeePayment;
use App\Models\State;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AcademyDailyOperationsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_academy_a_and_b_same_course_isolation_and_assignment_grading(): void
    {
        Storage::fake('public');

        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $academyA = Centre::create([
            'centre_code' => 'BSN-ACA1', 'centre_name' => 'Academy Alpha', 'director_name' => 'Alpha Dir',
            'email' => 'alpha@bharatskillnova.com', 'mobile' => '9811100001',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Block A', 'pincode' => '110001', 'affiliation_date' => now()->toDateString(),
            'valid_upto' => now()->addYear()->toDateString(), 'status' => 'active',
        ]);

        $academyB = Centre::create([
            'centre_code' => 'BSN-ACB2', 'centre_name' => 'Academy Beta', 'director_name' => 'Beta Dir',
            'email' => 'beta@bharatskillnova.com', 'mobile' => '9811100002',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Block B', 'pincode' => '110002', 'affiliation_date' => now()->toDateString(),
            'valid_upto' => now()->addYear()->toDateString(), 'status' => 'active',
        ]);

        // Same course name in Academy A and Academy B + another unenrolled course in Academy A
        $courseA = Course::create([
            'course_code' => 'DCA-A', 'course_name' => 'DCA - Diploma in Computer Applications',
            'short_name' => 'DCA', 'slug' => 'dca-academy-a', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 8000, 'status' => true,
        ]);
        $courseB = Course::create([
            'course_code' => 'DCA-B', 'course_name' => 'DCA - Diploma in Computer Applications',
            'short_name' => 'DCA', 'slug' => 'dca-academy-b', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 8000, 'status' => true,
        ]);
        $otherCourseA = Course::create([
            'course_code' => 'ADCA-A', 'course_name' => 'ADCA',
            'short_name' => 'ADCA', 'slug' => 'adca-academy-a', 'eligibility' => '12th Pass', 'duration' => '12 Months', 'course_fee' => 14000, 'status' => true,
        ]);

        $batchA = Batch::create([
            'centre_id' => $academyA->id, 'course_id' => $courseA->id,
            'batch_name' => 'Morning DCA', 'batch_code' => 'DCA-M1',
            'start_time' => '09:00:00', 'end_time' => '11:00:00',
            'start_date' => now()->toDateString(), 'status' => 'active',
        ]);

        $facultyUserA = User::factory()->create([
            'email' => 'faculty.a@bharatskillnova.com', 'role' => 'staff',
            'centre_id' => $academyA->id, 'is_active' => true,
        ]);

        $studentUserA = User::factory()->create([
            'email' => 'student.a@bharatskillnova.com', 'role' => 'student',
            'centre_id' => $academyA->id, 'is_active' => true,
        ]);
        $studentA = Student::create([
            'user_id' => $studentUserA->id, 'centre_id' => $academyA->id,
            'registration_no' => 'BSN-REG-A1', 'roll_no' => 'BSN-ROLL-A1',
            'full_name' => 'Aarav Sharma', 'father_name' => 'Rajesh Sharma',
            'gender' => 'male', 'dob' => '2004-05-10', 'mobile' => '9811100011',
            'email' => 'student.a@bharatskillnova.com', 'state_id' => $state->id,
            'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110001', 'address' => 'Block A, Delhi', 'status' => 'enrolled',
        ]);
        $admissionA = Admission::create([
            'student_id' => $studentA->id, 'centre_id' => $academyA->id, 'course_id' => $courseA->id, 'batch_id' => $batchA->id,
            'admission_no' => 'ADM-A1', 'admission_date' => now()->toDateString(),
            'course_fee' => 8000, 'discount' => 0, 'net_fee' => 8000, 'total_paid' => 3000, 'status' => 'active',
        ]);

        $studentUserB = User::factory()->create([
            'email' => 'student.b@bharatskillnova.com', 'role' => 'student',
            'centre_id' => $academyB->id, 'is_active' => true,
        ]);
        $studentB = Student::create([
            'user_id' => $studentUserB->id, 'centre_id' => $academyB->id,
            'registration_no' => 'BSN-REG-B2', 'roll_no' => 'BSN-ROLL-B2',
            'full_name' => 'Priya Verma', 'father_name' => 'Suresh Verma',
            'gender' => 'female', 'dob' => '2004-08-12', 'mobile' => '9811100022',
            'email' => 'student.b@bharatskillnova.com', 'state_id' => $state->id,
            'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110002', 'address' => 'Block B, Delhi', 'status' => 'enrolled',
        ]);
        $admissionB = Admission::create([
            'student_id' => $studentB->id, 'centre_id' => $academyB->id, 'course_id' => $courseB->id,
            'admission_no' => 'ADM-B2', 'admission_date' => now()->toDateString(),
            'course_fee' => 8000, 'discount' => 0, 'net_fee' => 8000, 'total_paid' => 4000, 'status' => 'active',
        ]);

        $paymentB = FeePayment::create([
            'admission_id' => $admissionB->id, 'student_id' => $studentB->id, 'centre_id' => $academyB->id,
            'receipt_no' => 'BSN-RCP-B001', 'amount' => 4000, 'payment_mode' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        // Create study material files on fake storage
        Storage::disk('public')->put('study_materials/a_dca.pdf', 'PDF A');
        Storage::disk('public')->put('study_materials/b_dca.pdf', 'PDF B');
        Storage::disk('public')->put('study_materials/a_adca.pdf', 'PDF ADCA');

        $matA = StudyMaterial::create([
            'centre_id' => $academyA->id, 'course_id' => $courseA->id, 'batch_id' => $batchA->id,
            'title' => 'Alpha DCA Notes', 'slug' => 'alpha-dca-notes', 'material_type' => 'notes',
            'file_path' => 'study_materials/a_dca.pdf', 'uploaded_by' => $facultyUserA->id, 'status' => true,
        ]);
        $matB = StudyMaterial::create([
            'centre_id' => $academyB->id, 'course_id' => $courseB->id,
            'title' => 'Beta DCA Notes', 'slug' => 'beta-dca-notes', 'material_type' => 'notes',
            'file_path' => 'study_materials/b_dca.pdf', 'status' => true,
        ]);
        $matUnenrolledA = StudyMaterial::create([
            'centre_id' => $academyA->id, 'course_id' => $otherCourseA->id,
            'title' => 'Alpha ADCA Secret', 'slug' => 'alpha-adca-secret', 'material_type' => 'notes',
            'file_path' => 'study_materials/a_adca.pdf', 'uploaded_by' => $facultyUserA->id, 'status' => true,
        ]);

        // 1. Isolation checks for Student A
        $this->actingAs($studentUserA)->get('/student/study-materials')
            ->assertStatus(200)
            ->assertSee('Alpha DCA Notes')
            ->assertDontSee('Beta DCA Notes')
            ->assertDontSee('Alpha ADCA Secret');

        // Direct download URL checks
        $this->actingAs($studentUserA)->get("/student/study-materials/{$matA->id}/download")->assertStatus(200);
        $this->actingAs($studentUserA)->get("/student/study-materials/{$matB->id}/download")->assertStatus(403);
        $this->actingAs($studentUserA)->get("/student/study-materials/{$matUnenrolledA->id}/download")->assertStatus(403);

        // Receipt IDOR check: Student A cannot access Student B's receipt
        $this->actingAs($studentUserA)->get("/student/fees/receipts/{$paymentB->id}")->assertStatus(403);

        // 2. Faculty uploads assignment -> Student submits -> Faculty grades
        $this->actingAs($facultyUserA)->post('/faculty/materials', [
            'title'         => 'HTML Portfolio Assignment',
            'course_id'     => $courseA->id,
            'batch_id'      => $batchA->id,
            'material_type' => 'assignment',
            'due_date'      => now()->addDays(7)->toDateString(),
            'status'        => 1,
        ])->assertRedirect();

        $assignment = StudyMaterial::where('title', 'HTML Portfolio Assignment')->firstOrFail();

        $this->actingAs($studentUserA)->post("/student/assignments/{$assignment->id}/submit", [
            'submission_text' => 'Submitted my HTML portfolio project link.',
        ])->assertRedirect();

        $submission = AssignmentSubmission::where('study_material_id', $assignment->id)
            ->where('student_id', $studentA->id)
            ->firstOrFail();

        $this->actingAs($facultyUserA)->post("/faculty/assignments/{$submission->id}/grade", [
            'marks'    => 92,
            'feedback' => 'Clean semantic HTML and responsive layout.',
        ])->assertRedirect();

        $submission->refresh();
        $this->assertEquals(92.00, (float) $submission->marks);
        $this->assertEquals('Clean semantic HTML and responsive layout.', $submission->feedback);

        // 3. Student Dashboard & Portal pages + Admin CSV Export checks
        $this->actingAs($studentUserA)->get('/student/dashboard')->assertStatus(200);
        $this->actingAs($studentUserA)->get('/student/id-card')->assertStatus(200);
        $this->actingAs($studentUserA)->get('/student/fees')->assertStatus(200);
        $this->actingAs($studentUserA)->get('/student/attendance')->assertStatus(200);

        $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $this->actingAs($superAdmin)->get('/admin/reports/students')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/reports/students/export')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/reports/fees/export')->assertStatus(200);
    }
}
