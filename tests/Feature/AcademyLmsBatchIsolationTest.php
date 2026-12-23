<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AssignmentSubmission;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\Role;
use App\Models\State;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AcademyLmsBatchIsolationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_same_course_two_academies_and_two_batches_lms_list_and_direct_file_isolation(): void
    {
        Storage::fake('public');

        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $academyA = Centre::create([
            'centre_code' => 'BSN-LMS-A', 'centre_name' => 'Academy Alpha', 'director_name' => 'Dir A',
            'email' => 'lms.a@bharatskillnova.com', 'mobile' => '9812000001',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Block A', 'pincode' => '110001', 'affiliation_date' => now()->toDateString(), 'status' => 'active',
        ]);
        $academyB = Centre::create([
            'centre_code' => 'BSN-LMS-B', 'centre_name' => 'Academy Beta', 'director_name' => 'Dir B',
            'email' => 'lms.b@bharatskillnova.com', 'mobile' => '9812000002',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Block B', 'pincode' => '110002', 'affiliation_date' => now()->toDateString(), 'status' => 'active',
        ]);

        $cat = CourseCategory::create(['name' => 'Computer & IT', 'slug' => 'it-lms-iso', 'status' => true]);
        // Same course name for Academy A and Academy B
        $courseA = Course::create([
            'category_id' => $cat->id, 'course_code' => 'DCA-LMS-A', 'course_name' => 'Diploma in Computer Applications',
            'short_name' => 'DCA', 'slug' => 'dca-lms-a', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 8000, 'status' => true,
        ]);
        $courseB = Course::create([
            'category_id' => $cat->id, 'course_code' => 'DCA-LMS-B', 'course_name' => 'Diploma in Computer Applications',
            'short_name' => 'DCA', 'slug' => 'dca-lms-b', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 8000, 'status' => true,
        ]);

        $staffRole = Role::firstOrCreate(['name' => 'staff'], ['display_name' => 'Faculty / Teacher']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);

        $facultyA = User::create([
            'name' => 'Faculty A', 'email' => 'fac.a.lms@bharatskillnova.com',
            'password' => Hash::make('Teach@123'), 'role' => 'staff', 'centre_id' => $academyA->id, 'is_active' => true,
        ]);
        $facultyA->roles()->sync([$staffRole->id]);

        // Two batches inside Academy A
        $batch1 = Batch::create([
            'centre_id' => $academyA->id, 'course_id' => $courseA->id, 'faculty_user_id' => $facultyA->id,
            'batch_name' => 'Academy A Batch 1 (Morning)', 'start_time' => '09:00', 'end_time' => '11:00', 'days' => 'Mon-Sat', 'status' => 'active',
        ]);
        $batch2 = Batch::create([
            'centre_id' => $academyA->id, 'course_id' => $courseA->id,
            'batch_name' => 'Academy A Batch 2 (Evening)', 'start_time' => '16:00', 'end_time' => '18:00', 'days' => 'Mon-Sat', 'status' => 'active',
        ]);

        // Eligible Student in Academy A Batch 1
        $stuUserA1 = User::create([
            'name' => 'Student A1', 'email' => 'stu.a1.lms@bharatskillnova.com',
            'password' => Hash::make('Stud@123'), 'role' => 'student', 'centre_id' => $academyA->id, 'is_active' => true,
        ]);
        $stuUserA1->roles()->sync([$studentRole->id]);
        $stuA1 = Student::create([
            'user_id' => $stuUserA1->id, 'centre_id' => $academyA->id, 'registration_no' => 'BSN-LMS-A1', 'roll_no' => 'LMSA1',
            'full_name' => 'Student A1', 'father_name' => 'F1', 'dob' => '2004-01-01', 'gender' => 'male', 'mobile' => '9812000011',
            'email' => 'stu.a1.lms@bharatskillnova.com', 'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110001', 'address' => 'A1', 'status' => 'enrolled',
        ]);
        Admission::create([
            'centre_id' => $academyA->id, 'student_id' => $stuA1->id, 'course_id' => $courseA->id, 'batch_id' => $batch1->id,
            'admission_no' => 'ADM-LMSA1', 'admission_date' => now()->toDateString(), 'course_fee' => 8000, 'discount' => 0, 'net_fee' => 8000, 'total_paid' => 8000, 'status' => 'active',
        ]);

        // Unassigned-Batch Student in Academy A Batch 2 (same academy, same course name, different batch)
        $stuUserA2 = User::create([
            'name' => 'Student A2', 'email' => 'stu.a2.lms@bharatskillnova.com',
            'password' => Hash::make('Stud@123'), 'role' => 'student', 'centre_id' => $academyA->id, 'is_active' => true,
        ]);
        $stuUserA2->roles()->sync([$studentRole->id]);
        $stuA2 = Student::create([
            'user_id' => $stuUserA2->id, 'centre_id' => $academyA->id, 'registration_no' => 'BSN-LMS-A2', 'roll_no' => 'LMSA2',
            'full_name' => 'Student A2', 'father_name' => 'F2', 'dob' => '2004-01-02', 'gender' => 'female', 'mobile' => '9812000012',
            'email' => 'stu.a2.lms@bharatskillnova.com', 'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110001', 'address' => 'A2', 'status' => 'enrolled',
        ]);
        Admission::create([
            'centre_id' => $academyA->id, 'student_id' => $stuA2->id, 'course_id' => $courseA->id, 'batch_id' => $batch2->id,
            'admission_no' => 'ADM-LMSA2', 'admission_date' => now()->toDateString(), 'course_fee' => 8000, 'discount' => 0, 'net_fee' => 8000, 'total_paid' => 8000, 'status' => 'active',
        ]);

        // Student in Academy B (different academy, same course name)
        $stuUserB1 = User::create([
            'name' => 'Student B1', 'email' => 'stu.b1.lms@bharatskillnova.com',
            'password' => Hash::make('Stud@123'), 'role' => 'student', 'centre_id' => $academyB->id, 'is_active' => true,
        ]);
        $stuUserB1->roles()->sync([$studentRole->id]);
        $stuB1 = Student::create([
            'user_id' => $stuUserB1->id, 'centre_id' => $academyB->id, 'registration_no' => 'BSN-LMS-B1', 'roll_no' => 'LMSB1',
            'full_name' => 'Student B1', 'father_name' => 'FB1', 'dob' => '2004-01-03', 'gender' => 'male', 'mobile' => '9812000013',
            'email' => 'stu.b1.lms@bharatskillnova.com', 'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110002', 'address' => 'B1', 'status' => 'enrolled',
        ]);
        Admission::create([
            'centre_id' => $academyB->id, 'student_id' => $stuB1->id, 'course_id' => $courseB->id,
            'admission_no' => 'ADM-LMSB1', 'admission_date' => now()->toDateString(), 'course_fee' => 8000, 'discount' => 0, 'net_fee' => 8000, 'total_paid' => 8000, 'status' => 'active',
        ]);

        // Faculty A publishes assignment with PDF specifically for Academy A Batch 1
        $this->actingAs($facultyA)->post('/faculty/materials', [
            'title'         => 'Batch 1 Lab Assignment',
            'course_id'     => $courseA->id,
            'batch_id'      => $batch1->id,
            'material_type' => 'assignment',
            'due_date'      => now()->addDays(5)->toDateString(),
            'file'          => UploadedFile::fake()->create('batch1_lab.pdf', 120, 'application/pdf'),
            'status'        => 1,
        ])->assertRedirect();

        $assignment = StudyMaterial::where('title', 'Batch 1 Lab Assignment')->firstOrFail();

        // Eligible Student A1: sees in list, downloads file, submits assignment
        $this->actingAs($stuUserA1)->get('/student/study-materials')->assertOk()->assertSee('Batch 1 Lab Assignment');
        $this->actingAs($stuUserA1)->get("/student/study-materials/{$assignment->id}/download")->assertOk();
        $this->actingAs($stuUserA1)->post("/student/assignments/{$assignment->id}/submit", [
            'submission_text' => 'Completed Batch 1 Lab Assignment.',
        ])->assertRedirect();

        $sub = AssignmentSubmission::where('study_material_id', $assignment->id)
            ->where('student_id', $stuA1->id)
            ->firstOrFail();

        // Faculty A grades & gives feedback -> Student A1 sees feedback on portal
        $this->actingAs($facultyA)->post("/faculty/assignments/{$sub->id}/grade", [
            'marks'    => 88,
            'feedback' => 'Well structured Batch 1 solution.',
        ])->assertRedirect();

        $this->actingAs($stuUserA1)->get('/student/study-materials')
            ->assertOk()
            ->assertSee('Well structured Batch 1 solution.');

        // Unassigned Batch Student A2: denied in list, direct download (403), and submission (403)
        $this->actingAs($stuUserA2)->get('/student/study-materials')->assertOk()->assertDontSee('Batch 1 Lab Assignment');
        $this->actingAs($stuUserA2)->get("/student/study-materials/{$assignment->id}/download")->assertForbidden();
        $this->actingAs($stuUserA2)->post("/student/assignments/{$assignment->id}/submit", [
            'submission_text' => 'Unauthorized cross-batch submit.',
        ])->assertForbidden();

        // Other Academy Student B1 (same course name): denied in list, direct download (403), and submission (403)
        $this->actingAs($stuUserB1)->get('/student/study-materials')->assertOk()->assertDontSee('Batch 1 Lab Assignment');
        $this->actingAs($stuUserB1)->get("/student/study-materials/{$assignment->id}/download")->assertForbidden();
        $this->actingAs($stuUserB1)->post("/student/assignments/{$assignment->id}/submit", [
            'submission_text' => 'Unauthorized cross-academy submit.',
        ])->assertForbidden();
    }
}
