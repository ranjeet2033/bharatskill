<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AdmitCard;
use App\Models\Centre;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\District;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Marksheet;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestQuestion;
use App\Models\State;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MockTestExamCertificateDemoTest extends TestCase
{
    use DatabaseTransactions;

    public function test_demo_1_guest_zero_registration_mock_test_to_result_and_idempotency(): void
    {
        $course = Course::create([
            'course_code' => 'SSC-01', 'course_name' => 'SSC CGL Prep', 'short_name' => 'SSC',
            'slug' => 'ssc-cgl-prep', 'eligibility' => '12th Pass', 'duration' => '6 Months', 'course_fee' => 5000, 'status' => true,
        ]);

        $freeTest = MockTest::create([
            'course_id' => $course->id, 'title' => 'SSC CGL Free Tier-1', 'slug' => 'ssc-cgl-free-tier-1',
            'duration_minutes' => 30, 'total_marks' => 10, 'passing_percentage' => 40, 'price' => 0, 'status' => true,
        ]);

        $q1 = MockTestQuestion::create([
            'mock_test_id' => $freeTest->id, 'question' => 'Capital of India?',
            'option_a' => 'Mumbai', 'option_b' => 'New Delhi', 'option_c' => 'Kolkata', 'option_d' => 'Chennai',
            'correct_option' => 'B', 'marks' => 5, 'sort_order' => 1,
        ]);
        $q2 = MockTestQuestion::create([
            'mock_test_id' => $freeTest->id, 'question' => '2 + 2 = ?',
            'option_a' => '3', 'option_b' => '4', 'option_c' => '5', 'option_d' => '6',
            'correct_option' => 'B', 'marks' => 5, 'sort_order' => 2,
        ]);

        $paidTest = MockTest::create([
            'course_id' => $course->id, 'title' => 'SSC Premium Series', 'slug' => 'ssc-premium-series',
            'duration_minutes' => 60, 'total_marks' => 100, 'passing_percentage' => 40, 'price' => 299, 'status' => true,
        ]);

        // Paid test cannot be started without purchase
        $this->get("/mock-tests/{$paidTest->id}/start")->assertRedirect();

        // Guest starts free test with zero registration, OTP, or password
        $this->post("/mock-tests/{$freeTest->id}/guest-start", [])
            ->assertRedirect("/mock-tests/{$freeTest->id}/start");

        $startResp = $this->get("/mock-tests/{$freeTest->id}/start");
        $startResp->assertStatus(200)->assertSee('Capital of India?');

        $sessionData = session('mock_test_session_' . $freeTest->id);
        $this->assertNotEmpty($sessionData['attempt_token']);

        // Autosave works
        $this->post("/mock-tests/{$freeTest->id}/autosave", [
            'answers' => [$q1->id => 'B'],
        ])->assertStatus(200)->assertJson(['saved' => true]);

        // Submit answers
        $submitResp = $this->post("/mock-tests/{$freeTest->id}/submit", [
            'attempt_token' => $sessionData['attempt_token'],
            'answers'       => [$q1->id => 'B', $q2->id => 'B'],
        ]);
        $attempt = MockTestAttempt::where('mock_test_id', $freeTest->id)->firstOrFail();
        $submitResp->assertRedirect("/mock-tests/attempts/{$attempt->id}/result");

        // Duplicate submit with same attempt_token MUST NOT create a second result
        $this->post("/mock-tests/{$freeTest->id}/submit", [
            'attempt_token' => $sessionData['attempt_token'],
            'answers'       => [$q1->id => 'B', $q2->id => 'B'],
        ])->assertRedirect("/mock-tests/attempts/{$attempt->id}/result");

        $this->assertEquals(1, MockTestAttempt::where('access_token', $sessionData['attempt_token'])->count());

        // Result page displays score & rank
        $this->get("/mock-tests/attempts/{$attempt->id}/result")
            ->assertStatus(200)
            ->assertSee('Congratulations! You Passed')
            ->assertSee('#1');
    }

    public function test_demo_2_and_3_student_admit_card_marksheet_and_certificate_qr_revocation(): void
    {
        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $centre = Centre::create([
            'centre_code' => 'BSN-DEMO1', 'centre_name' => 'SkillNova Model Academy', 'director_name' => 'Director',
            'email' => 'demo@bharatskillnova.com', 'mobile' => '9811199999',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi',
            'address' => 'Connaught Place', 'pincode' => '110001',
            'affiliation_date' => now()->toDateString(), 'valid_upto' => now()->addYear()->toDateString(), 'status' => 'active',
        ]);

        $course = Course::create([
            'course_code' => 'DCA-D1', 'course_name' => 'DCA Certification', 'short_name' => 'DCA',
            'slug' => 'dca-cert-demo', 'eligibility' => '10th Pass', 'duration' => '6 Months', 'course_fee' => 7000, 'status' => true,
        ]);

        $studentUser = User::factory()->create(['role' => 'student', 'centre_id' => $centre->id, 'is_active' => true]);
        $student = Student::create([
            'user_id' => $studentUser->id, 'centre_id' => $centre->id,
            'registration_no' => 'BSN-STU-9001', 'roll_no' => 'BSN-R-9001',
            'full_name' => 'Kiran Patel', 'father_name' => 'Mahesh Patel',
            'gender' => 'female', 'dob' => '2003-04-15',
            'mobile' => '9898989898', 'email' => 'private.kiran@example.com',
            'state_id' => $state->id, 'district_id' => $district->id, 'city' => 'Delhi', 'pincode' => '110001',
            'address' => 'Private Secret Street 42', 'status' => 'enrolled',
        ]);

        $admission = Admission::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'admission_no' => 'ADM-9001', 'admission_date' => now()->toDateString(),
            'course_fee' => 7000, 'discount' => 0, 'net_fee' => 7000, 'total_paid' => 7000, 'status' => 'active',
        ]);

        $exam = Exam::create([
            'course_id' => $course->id, 'exam_title' => 'DCA Final Exam', 'exam_code' => 'EXM-9001',
            'session_name' => '2026-2027',
            'exam_date' => now()->addDays(5)->toDateString(), 'start_time' => '10:00:00', 'end_time' => '12:00:00',
            'total_marks' => 100, 'passing_marks' => 40, 'status' => 'scheduled',
        ]);

        AdmitCard::create([
            'exam_id' => $exam->id, 'student_id' => $student->id, 'centre_id' => $centre->id,
            'roll_no' => $student->roll_no, 'admit_card_no' => 'AC-9001', 'exam_venue' => 'SkillNova Main Hall', 'issued_at' => now(),
        ]);

        $examResult = ExamResult::create([
            'exam_id' => $exam->id, 'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'total_marks_obtained' => 86, 'total_max_marks' => 100, 'percentage' => 86.00,
            'grade' => 'A+', 'result_status' => 'passed', 'published_at' => now(),
        ]);

        Marksheet::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'exam_result_id' => $examResult->id, 'marksheet_no' => 'BSN-MS-9001',
            'serial_no' => 'MS9001', 'issue_date' => now()->toDateString(), 'status' => 'issued',
        ]);

        $cert = Certificate::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'exam_result_id' => $examResult->id, 'certificate_no' => 'BSN-CERT-9001',
            'serial_no' => 'CERT9001', 'issue_date' => now()->toDateString(), 'grade' => 'A+',
            'status' => 'issued', 'certificate_issuer_type' => 'bharat_skillnova',
        ]);

        // Demo 2: Student Admit Card -> Exam Published -> Published Marksheet
        $this->actingAs($studentUser)->get("/student/exams/{$exam->id}/admit-card")->assertStatus(200);
        // Before publication, marksheet is blocked (403)
        $this->actingAs($studentUser)->get("/student/results/{$examResult->id}/marksheet")->assertStatus(403);
        // Publish exam results
        $exam->update(['status' => 'published']);
        $this->actingAs($studentUser)->get('/student/results')->assertStatus(200);
        $this->actingAs($studentUser)->get("/student/results/{$examResult->id}/marksheet")->assertStatus(200);

        // Demo 3a: QR Certificate Scan (Active + Privacy Guard + Issuer Clarity)
        $qrActive = $this->get('/verify/cert/BSN-CERT-9001');
        $qrActive->assertStatus(200)
            ->assertSee('OFFICIALLY VERIFIED & ACTIVE')
            ->assertSee('Kiran Patel')
            ->assertSee('BHARAT SKILLNOVA DEVELOPMENT MISSION')
            ->assertDontSee('private.kiran@example.com')
            ->assertDontSee('Private Secret Street 42');

        // Demo 3b: Super Admin Revokes Certificate -> QR Scan shows REVOKED
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $this->actingAs($superAdmin)->post("/admin/certificates/{$cert->id}/revoke", [
            'reason' => 'Clerical correction re-issue.',
        ])->assertRedirect();

        $this->get('/verify/cert/BSN-CERT-9001')
            ->assertStatus(200)
            ->assertSee('REVOKED');
    }

    public function test_registered_student_can_login_via_separate_mocktest_login_url_and_open_portal_in_new_tab(): void
    {
        $studentRole = \App\Models\Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);
        $studentUser = User::factory()->create([
            'email'     => 'mock.stu.' . uniqid() . '@bharatskillnova.com',
            'password'  => \Illuminate\Support\Facades\Hash::make('MockPass@123'),
            'role'      => 'student',
            'is_active' => true,
        ]);
        $studentUser->roles()->sync([$studentRole->id]);

        // 1. Separate Mock Test Login URL renders cleanly
        $this->get(route('mocktest.login'))
            ->assertOk()
            ->assertSee('Registered Student Mock Test Login');

        // 2. Registered student logs in via separate Mock Test Login URL -> redirects to Mock Test Portal
        $this->post(route('mocktest.login.submit'), [
            'login_id' => $studentUser->email,
            'password' => 'MockPass@123',
        ])->assertRedirect(route('mock-tests.index'));

        // 3. Homepage & public header show Study & Mock Test Portal in new tab (target="_blank")
        $this->get('/')
            ->assertOk()
            ->assertSee('Study')
            ->assertSee('target="_blank"', false)
            ->assertSee(config('bharatskillnova.destinations.study') ?: route('study.index'), false);

        // 4. Guest / Not Registered status vs Registered status on Study & Mock Test Portal
        $this->get('/mock-tests')
            ->assertOk()
            ->assertSee('STATUS: NOT REGISTERED (GUEST)');

        $state = \App\Models\State::first() ?? \App\Models\State::create(['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = \App\Models\District::where('state_id', $state->id)->first()
            ?? \App\Models\District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);
        $centre = Centre::factory()->create(['state_id' => $state->id, 'district_id' => $district->id]);
        $studentProfile = Student::factory()->create([
            'centre_id'   => $centre->id,
            'user_id'     => $studentUser->id,
            'state_id'    => $state->id,
            'district_id' => $district->id,
            'full_name'   => 'Mock Registered Learner',
        ]);

        $this->actingAs($studentUser)
            ->get('/mock-tests')
            ->assertOk()
            ->assertSee('STATUS: REGISTERED')
            ->assertSee('Mock Registered Learner')
            ->assertSee($studentProfile->roll_no);

        // 5. Configurable mocktest subdomain destination key exists
        $this->assertNotEmpty(config('bharatskillnova.destinations.mocktest'));
        $this->assertNotEmpty(config('bharatskillnova.destinations.mocktest_login'));
    }
}
