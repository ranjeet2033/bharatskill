<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\FeePayment;
use App\Models\MockTest;
use App\Models\MockTestQuestion;
use App\Models\PaymentReceipt;
use App\Models\Role;
use App\Models\State;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CommercialRetirementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_retired_store_and_paid_mock_test_checkout_endpoints_are_blocked(): void
    {
        $this->get('/store')->assertNotFound();
        $this->get('/store/my-purchases')->assertNotFound();
        $this->post('/store/checkout/initiate', ['product_id' => 1])->assertNotFound();
        $this->post('/store/checkout/verify', ['order_id' => 1])->assertNotFound();

        $this->get('/mock-tests/my-purchases')->assertNotFound();
        $this->post('/mock-tests/1/checkout/initiate')->assertNotFound();
        $this->post('/mock-tests/1/checkout/verify')->assertNotFound();

        $this->assertFalse(Route::has('store.index'));
        $this->assertFalse(Route::has('admin.store.products.index'));
        $this->assertFalse(Route::has('admin.mock-tests.orders'));
        $this->assertFalse(Route::has('mock-tests.checkout.initiate'));
    }

    public function test_guest_mock_test_student_material_and_academy_fee_receipt_still_work(): void
    {
        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $cat = CourseCategory::create(['name' => 'Computer & IT', 'slug' => 'computer-it-ret', 'status' => true]);
        $course = Course::create([
            'category_id' => $cat->id,
            'course_code' => 'DCA-RET-01',
            'course_name' => 'Diploma in Computer Applications',
            'short_name' => 'DCA',
            'slug' => 'dca-ret-01',
            'eligibility' => '10th Pass',
            'duration' => '6 Months',
            'course_fee' => 6000,
            'status' => true,
        ]);

        // 1. Guest Mock Test Start -> Quiz -> Submit -> Result
        $mockTest = MockTest::create([
            'title' => 'Free Computer Awareness Test',
            'slug' => 'free-computer-awareness-ret',
            'course_id' => $course->id,
            'duration_minutes' => 15,
            'total_marks' => 10,
            'passing_percentage' => 40,
            'price' => 0,
            'status' => true,
        ]);

        MockTestQuestion::create([
            'mock_test_id' => $mockTest->id,
            'question' => 'What does CPU stand for?',
            'option_a' => 'Central Processing Unit',
            'option_b' => 'Control Panel Unit',
            'option_c' => 'Core Power Unit',
            'option_d' => 'Central Program Utility',
            'correct_option' => 'a',
            'marks' => 10,
        ]);

        $this->get('/mock-tests')->assertOk()->assertDontSee('Buy & Start Test');

        $startResp = $this->post(route('mock-tests.guest-start', $mockTest->id), [
            'customer_name' => 'Guest Candidate',
            'customer_mobile' => '9876500001',
        ]);
        $startResp->assertRedirect();

        // 2. Academy Fee Receipt & Student Authorized Material
        $centre = Centre::create([
            'centre_code' => 'BSN-RET-01',
            'centre_name' => 'Bharat SkillNova Demo Academy',
            'director_name' => 'Director',
            'email' => 'academy.ret@bharatskillnova.com',
            'mobile' => '9876500002',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'address' => 'Connaught Place',
            'pincode' => '110001',
            'affiliation_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $centreRole = Role::firstOrCreate(['name' => 'centre'], ['display_name' => 'Academy Admin']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);

        $centreUser = User::create([
            'name' => 'Academy Admin',
            'email' => 'academy.ret@bharatskillnova.com',
            'password' => Hash::make('secret123'),
            'role' => 'centre',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);
        $centreUser->roles()->sync([$centreRole->id]);

        $studentUser = User::create([
            'name' => 'Riya Sharma',
            'email' => 'riya.ret@bharatskillnova.com',
            'password' => Hash::make('secret123'),
            'role' => 'student',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);
        $studentUser->roles()->sync([$studentRole->id]);

        $student = Student::create([
            'user_id' => $studentUser->id,
            'centre_id' => $centre->id,
            'registration_no' => 'BSN-2026-RET01',
            'roll_no' => 'RET001',
            'full_name' => 'Riya Sharma',
            'father_name' => 'S. Sharma',
            'dob' => '2003-05-10',
            'gender' => 'female',
            'mobile' => '9876500003',
            'email' => 'riya.ret@bharatskillnova.com',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'New Delhi',
            'pincode' => '110001',
            'address' => 'Connaught Place',
            'status' => 'enrolled',
        ]);

        $admission = Admission::create([
            'centre_id' => $centre->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-RET-01',
            'admission_date' => now()->toDateString(),
            'course_fee' => 6000,
            'discount' => 0,
            'net_fee' => 6000,
            'total_paid' => 2000,
            'status' => 'active',
        ]);

        $payment = FeePayment::create([
            'admission_id' => $admission->id,
            'student_id' => $student->id,
            'centre_id' => $centre->id,
            'receipt_no' => 'RCP-RET-001',
            'amount' => 2000,
            'payment_mode' => 'cash',
            'payment_date' => now()->toDateString(),
            'collected_by' => $centreUser->id,
        ]);

        $receipt = PaymentReceipt::create([
            'receipt_no' => 'RCP-RET-001',
            'fee_payment_id' => $payment->id,
            'student_id' => $student->id,
            'admission_id' => $admission->id,
            'centre_id' => $centre->id,
            'amount' => 2000,
            'payment_mode' => 'cash',
            'receipt_date' => now()->toDateString(),
            'qr_token' => \Illuminate\Support\Str::uuid()->toString(),
            'issued_by' => $centreUser->id,
        ]);

        StudyMaterial::create([
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'title' => 'DCA Module 1 Notes',
            'slug' => 'dca-module-1-notes-ret',
            'type' => 'link',
            'external_url' => 'https://bharatskillnova.com/notes/dca-1',
            'is_published' => true,
            'uploaded_by' => $centreUser->id,
        ]);

        $this->actingAs($centreUser)
            ->get(route('centre.fees.receipt', $payment->id))
            ->assertOk()
            ->assertSee('RCP-RET-001');

        $this->actingAs($studentUser)
            ->get(route('student.study-materials'))
            ->assertOk()
            ->assertSee('DCA Module 1 Notes');
    }
}
