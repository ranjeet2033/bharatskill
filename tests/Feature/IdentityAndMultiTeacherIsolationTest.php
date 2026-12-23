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
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IdentityAndMultiTeacherIsolationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_configurable_destinations_and_all_role_auth_edge_cases(): void
    {
        $destinations = config('bharatskillnova.destinations');
        $this->assertArrayHasKey('public', $destinations);
        $this->assertArrayHasKey('portal', $destinations);
        $this->assertArrayHasKey('learn', $destinations);
        $this->assertArrayHasKey('verify', $destinations);

        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $activeCentre = Centre::create([
            'centre_code' => 'BSN-AUTH-01',
            'centre_name' => 'Active Auth Academy',
            'director_name' => 'Director',
            'email' => 'auth.active@bharatskillnova.com',
            'mobile' => '9810000001',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'address' => 'CP',
            'pincode' => '110001',
            'affiliation_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $suspendedCentre = Centre::create([
            'centre_code' => 'BSN-SUSP-01',
            'centre_name' => 'Suspended Academy',
            'director_name' => 'Director 2',
            'email' => 'auth.susp@bharatskillnova.com',
            'mobile' => '9810000002',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'address' => 'CP',
            'pincode' => '110001',
            'affiliation_date' => now()->toDateString(),
            'status' => 'suspended',
        ]);

        // Inactive user cannot login
        $inactiveRole = Role::firstOrCreate(['name' => 'centre'], ['display_name' => 'Academy Admin']);
        $inactiveUser = User::create([
            'name' => 'Inactive User',
            'email' => 'inactive.auth@bharatskillnova.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'centre',
            'centre_id' => $activeCentre->id,
            'is_active' => false,
        ]);
        $inactiveUser->roles()->sync([$inactiveRole->id]);

        $this->post('/login', [
            'email' => 'inactive.auth@bharatskillnova.com',
            'password' => 'Secret@123',
        ])->assertRedirect();
        $this->assertGuest();

        // Suspended academy centre user is blocked by CentreActiveMiddleware
        $suspUser = User::create([
            'name' => 'Suspended Academy Admin',
            'email' => 'susp.admin@bharatskillnova.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'centre',
            'centre_id' => $suspendedCentre->id,
            'is_active' => true,
        ]);
        $suspUser->roles()->sync([$inactiveRole->id]);

        $this->actingAs($suspUser)
            ->get('/centre/dashboard')
            ->assertRedirect(route('login'));
        $this->assertGuest();

        // Student login by Registration No, Roll No, Email, Mobile + Remember Me
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);
        $studentUser = User::create([
            'name' => 'Amit Kumar',
            'email' => 'amit.auth@bharatskillnova.com',
            'mobile' => '9810000099',
            'password' => Hash::make('Student@123'),
            'role' => 'student',
            'centre_id' => $activeCentre->id,
            'is_active' => true,
        ]);
        $studentUser->roles()->sync([$studentRole->id]);

        Student::create([
            'user_id' => $studentUser->id,
            'centre_id' => $activeCentre->id,
            'registration_no' => 'BSN-REG-9001',
            'roll_no' => 'BSN-ROL-9001',
            'full_name' => 'Amit Kumar',
            'father_name' => 'R. Kumar',
            'dob' => '2003-01-15',
            'gender' => 'male',
            'mobile' => '9810000099',
            'email' => 'amit.auth@bharatskillnova.com',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'pincode' => '110001',
            'address' => 'Delhi',
            'status' => 'enrolled',
        ]);

        foreach (['BSN-REG-9001', 'BSN-ROL-9001', 'amit.auth@bharatskillnova.com', '9810000099'] as $identifier) {
            $resp = $this->post('/student/login', [
                'login_id' => $identifier,
                'password' => 'Student@123',
                'remember' => 'on',
            ]);
            $resp->assertRedirect('/student/dashboard');
            $this->assertAuthenticatedAs($studentUser);
            $this->post('/logout');
        }

        // Login throttling triggers 429 after 6 failed attempts
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', [
                'email' => 'nonexistent@bharatskillnova.com',
                'password' => 'wrong',
            ]);
        }
        $this->post('/login', [
            'email' => 'nonexistent@bharatskillnova.com',
            'password' => 'wrong',
        ])->assertStatus(429);
    }

    public function test_two_teachers_in_same_academy_are_isolated_by_assigned_batch(): void
    {
        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $academy = Centre::create([
            'centre_code' => 'BSN-MT-01',
            'centre_name' => 'Multi Teacher Academy',
            'director_name' => 'Director',
            'email' => 'mt.academy@bharatskillnova.com',
            'mobile' => '9810000101',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'address' => 'CP',
            'pincode' => '110001',
            'affiliation_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $cat = CourseCategory::create(['name' => 'IT', 'slug' => 'it-mt', 'status' => true]);
        $course = Course::create([
            'category_id' => $cat->id,
            'course_code' => 'DCA-MT',
            'course_name' => 'DCA',
            'short_name' => 'DCA',
            'slug' => 'dca-mt',
            'eligibility' => '10th Pass',
            'duration' => '6 Months',
            'course_fee' => 5000,
            'status' => true,
        ]);

        $staffRole = Role::firstOrCreate(['name' => 'staff'], ['display_name' => 'Faculty / Teacher']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);

        $teacher1 = User::create([
            'name' => 'Teacher One',
            'email' => 'teacher1.mt@bharatskillnova.com',
            'password' => Hash::make('Teach@123'),
            'role' => 'staff',
            'centre_id' => $academy->id,
            'is_active' => true,
        ]);
        $teacher1->roles()->sync([$staffRole->id]);

        $teacher2 = User::create([
            'name' => 'Teacher Two',
            'email' => 'teacher2.mt@bharatskillnova.com',
            'password' => Hash::make('Teach@123'),
            'role' => 'staff',
            'centre_id' => $academy->id,
            'is_active' => true,
        ]);
        $teacher2->roles()->sync([$staffRole->id]);

        $batch1 = Batch::create([
            'centre_id' => $academy->id,
            'course_id' => $course->id,
            'faculty_user_id' => $teacher1->id,
            'batch_name' => 'Batch Alpha (Teacher 1)',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'days' => 'Mon-Sat',
            'status' => 'active',
        ]);

        $batch2 = Batch::create([
            'centre_id' => $academy->id,
            'course_id' => $course->id,
            'faculty_user_id' => $teacher2->id,
            'batch_name' => 'Batch Beta (Teacher 2)',
            'start_time' => '14:00',
            'end_time' => '16:00',
            'days' => 'Mon-Sat',
            'status' => 'active',
        ]);

        $stuUser1 = User::create([
            'name' => 'Student One',
            'email' => 'stu1.mt@bharatskillnova.com',
            'password' => Hash::make('Stud@123'),
            'role' => 'student',
            'centre_id' => $academy->id,
            'is_active' => true,
        ]);
        $stuUser1->roles()->sync([$studentRole->id]);

        $stu1 = Student::create([
            'user_id' => $stuUser1->id,
            'centre_id' => $academy->id,
            'registration_no' => 'BSN-MT-S1',
            'roll_no' => 'MT001',
            'full_name' => 'Student One',
            'father_name' => 'Father One',
            'dob' => '2004-02-10',
            'gender' => 'male',
            'mobile' => '9810000111',
            'email' => 'stu1.mt@bharatskillnova.com',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Delhi',
            'pincode' => '110001',
            'address' => 'Delhi',
            'status' => 'enrolled',
        ]);

        Admission::create([
            'centre_id' => $academy->id,
            'student_id' => $stu1->id,
            'course_id' => $course->id,
            'batch_id' => $batch1->id,
            'admission_no' => 'ADM-MT-1',
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'discount' => 0,
            'net_fee' => 5000,
            'total_paid' => 5000,
            'status' => 'active',
        ]);

        $mat2 = StudyMaterial::create([
            'centre_id' => $academy->id,
            'course_id' => $course->id,
            'batch_id' => $batch2->id,
            'uploaded_by' => $teacher2->id,
            'title' => 'Teacher 2 Private Assignment',
            'slug' => 't2-private-assign',
            'material_type' => 'assignment',
            'status' => true,
        ]);

        $sub2 = AssignmentSubmission::create([
            'centre_id' => $academy->id,
            'study_material_id' => $mat2->id,
            'student_id' => $stu1->id,
            'submission_text' => 'Work for Teacher 2',
        ]);

        // Teacher 1 sees Batch Alpha on dashboard, NOT Batch Beta or Teacher 2's material
        $this->actingAs($teacher1)
            ->get('/faculty/dashboard')
            ->assertOk()
            ->assertSee('Batch Alpha (Teacher 1)')
            ->assertDontSee('Batch Beta (Teacher 2)')
            ->assertDontSee('Teacher 2 Private Assignment');

        // Teacher 1 can open & mark attendance for Batch 1, but gets 403 for Batch 2
        $this->actingAs($teacher1)
            ->get(route('centre.batches.attendance', $batch1->id))
            ->assertOk();

        $this->actingAs($teacher1)
            ->get(route('centre.batches.attendance', $batch2->id))
            ->assertForbidden();

        // Teacher 1 can upload material to Batch 1, but gets 403 for Batch 2
        $this->actingAs($teacher1)
            ->post(route('faculty.materials.store'), [
                'title' => 'Teacher 1 Notes',
                'course_id' => $course->id,
                'batch_id' => $batch1->id,
                'material_type' => 'notes',
            ])->assertRedirect();

        $this->actingAs($teacher1)
            ->post(route('faculty.materials.store'), [
                'title' => 'Illegal Batch 2 Notes',
                'course_id' => $course->id,
                'batch_id' => $batch2->id,
                'material_type' => 'notes',
            ])->assertForbidden();

        // Teacher 1 cannot grade Teacher 2's submission
        $this->actingAs($teacher1)
            ->post(route('faculty.assignments.grade', $sub2->id), [
                'marks' => 95,
                'feedback' => 'Unauthorized',
            ])->assertForbidden();
    }
}
