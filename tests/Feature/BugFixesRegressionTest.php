<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminAdmissionController;
use App\Models\Admission;
use App\Models\AdmissionApplication;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Marksheet;
use App\Models\OnlineTransaction;
use App\Models\Setting;
use App\Models\State;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudyMaterial;
use App\Models\StudyPdf;
use App\Models\StudyPdfPurchase;
use App\Models\User;
use App\Services\CoinService;
use App\Services\FeeService;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BugFixesRegressionTest extends TestCase
{
    use DatabaseTransactions;

    protected function makeContext(): array
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $state = State::first() ?? State::create(['name' => 'Bihar', 'code' => 'BR', 'status' => true]);
        $district = District::where('state_id', $state->id)->first() ?? District::create(['state_id' => $state->id, 'name' => 'Patna', 'status' => true]);
        $centre = Centre::where('status', 'active')->first() ?? Centre::create([
            'centre_code' => 'REG-01',
            'centre_name' => 'Regression Academy',
            'director_name' => 'Director',
            'email' => 'regcentre@bharatskillnova.com',
            'mobile' => '9876540001',
            'address' => 'Main Road',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Patna',
            'pincode' => '800001',
            'affiliation_date' => now()->toDateString(),
            'affiliation_expiry' => now()->addYear()->toDateString(),
            'status' => 'active',
        ]);
        $category = CourseCategory::first() ?? CourseCategory::create(['name' => 'IT', 'slug' => 'it-' . uniqid(), 'status' => true]);
        $course = Course::where('status', true)->first() ?? Course::create([
            'category_id' => $category->id,
            'course_code' => 'CRS-' . rand(100, 999),
            'course_name' => 'Test Course',
            'slug' => 'test-course-' . uniqid(),
            'duration' => '6 Months',
            'duration_months' => 6,
            'course_fee' => 5000,
            'default_course_fee' => 5000,
            'status' => true,
        ]);

        return compact('admin', 'state', 'district', 'centre', 'course', 'category');
    }

    protected function makeStudent(array $ctx, string $suffix = ''): array
    {
        $user = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
            'mobile' => '9' . rand(100000000, 999999999),
        ]);
        $student = Student::create([
            'user_id' => $user->id,
            'centre_id' => $ctx['centre']->id,
            'registration_no' => 'REG-T-' . uniqid() . $suffix,
            'roll_no' => 'ROLL-T-' . rand(10000, 99999),
            'full_name' => 'Test Student ' . $suffix,
            'father_name' => 'Test Father',
            'dob' => '2004-05-10',
            'gender' => 'male',
            'mobile' => $user->mobile,
            'email' => $user->email,
            'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id,
            'city' => 'Patna',
            'address' => 'Main Road',
            'pincode' => '800001',
            'status' => 'enrolled',
        ]);
        return [$user, $student];
    }

    public function test_bug1_and_bug2_admission_approval_preserves_discount_and_single_installment_full_fee(): void
    {
        $ctx = $this->makeContext();
        $this->actingAs($ctx['admin']);

        // Case A: ₹5,000 fee + ₹500 admission fee + installments_count=1 + ₹500 discount -> net_fee=4500, 1 installment=4500
        $struct1 = FeeStructure::create([
            'course_id' => $ctx['course']->id,
            'centre_id' => $ctx['centre']->id,
            'name' => 'Single Installment Package',
            'total_fee' => 5000,
            'admission_fee' => 500,
            'installments_count' => 1,
            'is_active' => true,
        ]);

        $app1 = AdmissionApplication::create([
            'application_no' => 'APP-B1-' . rand(1000, 9999),
            'centre_id' => $ctx['centre']->id,
            'course_id' => $ctx['course']->id,
            'applicant_name' => 'Discount Student',
            'father_name' => 'Father Name',
            'dob' => '2004-01-01',
            'gender' => 'male',
            'mobile' => '91' . rand(10000000, 99999999),
            'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id,
            'city' => 'Patna',
            'address' => 'Road 1',
            'pincode' => '800001',
            'status' => 'pending',
        ]);

        $this->post(route('admin.admissions.application.approve', $app1->id), [
            'course_fee' => 5000,
            'discount_amount' => 500,
            'fee_structure_id' => $struct1->id,
        ])->assertStatus(302);

        $adm1 = Admission::where('student_id', $app1->fresh()->converted_student_id)->first();
        $this->assertNotNull($adm1);
        $this->assertEquals(4500.0, (float) $adm1->net_fee);
        $this->assertEquals(500.0, (float) $adm1->discount_amount);
        $fees1 = StudentFee::where('admission_id', $adm1->id)->get();
        $this->assertCount(1, $fees1);
        $this->assertEquals(4500.0, (float) $fees1->sum('amount'));

        // Case B: ₹5,000 fee + ₹500 admission fee + installments_count=1 + NO discount -> 1 installment=5000
        $app2 = AdmissionApplication::create([
            'application_no' => 'APP-B2-' . rand(1000, 9999),
            'centre_id' => $ctx['centre']->id,
            'course_id' => $ctx['course']->id,
            'applicant_name' => 'Full Fee Student',
            'father_name' => 'Father Name',
            'dob' => '2004-01-01',
            'gender' => 'male',
            'mobile' => '92' . rand(10000000, 99999999),
            'state_id' => $ctx['state']->id,
            'district_id' => $ctx['district']->id,
            'city' => 'Patna',
            'address' => 'Road 2',
            'pincode' => '800001',
            'status' => 'pending',
        ]);

        $this->post(route('admin.admissions.application.approve', $app2->id), [
            'course_fee' => 5000,
            'discount_amount' => 0,
            'fee_structure_id' => $struct1->id,
        ])->assertStatus(302);

        $adm2 = Admission::where('student_id', $app2->fresh()->converted_student_id)->first();
        $this->assertEquals(5000.0, (float) $adm2->net_fee);
        $fees2 = StudentFee::where('admission_id', $adm2->id)->get();
        $this->assertCount(1, $fees2);
        $this->assertEquals(5000.0, (float) $fees2->sum('amount'));
    }

    public function test_bug3_selected_installment_never_overpays_and_excess_allocates_to_next(): void
    {
        $ctx = $this->makeContext();
        $this->actingAs($ctx['admin']);
        [, $student] = $this->makeStudent($ctx, 'B3');

        $adm = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $ctx['centre']->id,
            'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B3-' . rand(1000, 9999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 2000,
            'net_fee' => 2000,
            'total_paid' => 0,
            'status' => 'active',
        ]);

        $inst1 = StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 1, 'title' => 'Inst 1', 'due_date' => now()->toDateString(), 'amount' => 500, 'paid_amount' => 0, 'status' => 'pending',
        ]);
        $inst2 = StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 2, 'title' => 'Inst 2', 'due_date' => now()->addMonth()->toDateString(), 'amount' => 1500, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        // Pay ₹800 targeting ₹500 installment #1 -> inst1=500 (paid), inst2=300 (partial)
        FeeService::collectPayment($adm, 800, 'cash', $inst1->id);

        $this->assertEquals(500.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('paid', $inst1->fresh()->status);
        $this->assertEquals(300.0, (float) $inst2->fresh()->paid_amount);
        $this->assertEquals('partial', $inst2->fresh()->status);
        $this->assertEquals(800.0, (float) $adm->fresh()->total_paid);

        // Foreign installment from another admission must be rejected
        $otherAdm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B3O-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 1000, 'net_fee' => 1000, 'total_paid' => 0, 'status' => 'active',
        ]);
        $foreignInst = StudentFee::create([
            'admission_id' => $otherAdm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 1, 'title' => 'Foreign', 'due_date' => now()->toDateString(), 'amount' => 1000, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        FeeService::collectPayment($adm->fresh(), 200, 'cash', $foreignInst->id);
    }

    public function test_bug4_custom_schedule_revision_after_payment_does_not_double_count(): void
    {
        $ctx = $this->makeContext();
        $this->actingAs($ctx['admin']);
        [, $student] = $this->makeStudent($ctx, 'B4');

        $adm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B4-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);

        $inst1 = StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 1, 'title' => 'Initial', 'due_date' => now()->toDateString(), 'amount' => 500, 'paid_amount' => 0, 'status' => 'pending',
        ]);
        StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 2, 'title' => 'Rest', 'due_date' => now()->addMonth()->toDateString(), 'amount' => 4500, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        $receipt = FeeService::collectPayment($adm, 500, 'cash', $inst1->id);

        // Revise custom schedule for total ₹5,000
        $this->post(route('admin.fees.schedule.store', $adm->id), [
            'course_fee' => 5000,
            'concession_amount' => 0,
            'installments' => [
                ['title' => 'Part 1', 'amount' => 2500, 'due_date' => now()->toDateString()],
                ['title' => 'Part 2', 'amount' => 2500, 'due_date' => now()->addMonth()->toDateString()],
            ],
        ])->assertStatus(302);

        $allFees = StudentFee::where('admission_id', $adm->id)->get();
        $this->assertEquals(5000.0, (float) $allFees->sum('amount'));
        $this->assertEquals(500.0, (float) $allFees->sum('paid_amount'));
        $remainingBalance = (float) $allFees->sum(fn ($f) => $f->amount - $f->paid_amount);
        $this->assertEquals(4500.0, $remainingBalance);
        $this->assertNotNull($receipt->fresh());
    }

    public function test_bug5_skill_coins_redemption_allocates_to_installments_and_completes_full_settlement(): void
    {
        $ctx = $this->makeContext();
        [, $student] = $this->makeStudent($ctx, 'B5');
        $student->update(['coin_balance' => 500]);

        $adm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B5-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 500, 'net_fee' => 500, 'total_paid' => 0, 'status' => 'active',
        ]);
        $inst1 = StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 1, 'title' => 'Inst 1', 'due_date' => now()->toDateString(), 'amount' => 300, 'paid_amount' => 0, 'status' => 'pending',
        ]);
        $inst2 = StudentFee::create([
            'admission_id' => $adm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'installment_no' => 2, 'title' => 'Inst 2', 'due_date' => now()->addMonth()->toDateString(), 'amount' => 200, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        // Partial coin redemption: ₹100
        CoinService::redeemStudentCoinsForFee($student, $adm, 100);
        $this->assertEquals(100.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('partial', $inst1->fresh()->status);
        $this->assertEquals(100.0, (float) $adm->fresh()->total_paid);

        // Full remaining settlement: ₹400
        CoinService::redeemStudentCoinsForFee($student->fresh(), $adm->fresh(), 400);
        $this->assertEquals(300.0, (float) $inst1->fresh()->paid_amount);
        $this->assertEquals('paid', $inst1->fresh()->status);
        $this->assertEquals(200.0, (float) $inst2->fresh()->paid_amount);
        $this->assertEquals('paid', $inst2->fresh()->status);
        $this->assertEquals(500.0, (float) $adm->fresh()->total_paid);
        $this->assertEquals('completed', $adm->fresh()->status);
    }

    public function test_bug6_and_bug9_student_dues_isolated_by_admission_and_materials_isolated_by_batch(): void
    {
        $ctx = $this->makeContext();
        [$stuUser, $student] = $this->makeStudent($ctx, 'B6');
        $course2 = Course::create([
            'category_id' => $ctx['category']->id,
            'course_code' => 'CRS2-' . rand(100, 999),
            'course_name' => 'Second Course',
            'slug' => 'second-course-' . uniqid(),
            'duration' => '6 Months', 'duration_months' => 6,
            'eligibility' => '10th Pass',
            'course_fee' => 5000, 'default_course_fee' => 5000, 'status' => true,
        ]);

        $batchA = Batch::create([
            'centre_id' => $ctx['centre']->id, 'course_id' => $course2->id, 'batch_name' => 'Batch A',
            'start_date' => now()->toDateString(), 'start_time' => '09:00:00', 'end_time' => '11:00:00', 'status' => 'active',
        ]);
        $batchB = Batch::create([
            'centre_id' => $ctx['centre']->id, 'course_id' => $course2->id, 'batch_name' => 'Batch B',
            'start_date' => now()->toDateString(), 'start_time' => '12:00:00', 'end_time' => '14:00:00', 'status' => 'active',
        ]);

        // Old course admission: ₹4,000 paid
        $oldAdm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-OLD-' . rand(1000, 9999), 'admission_date' => now()->subMonths(6)->toDateString(),
            'course_fee' => 4000, 'net_fee' => 4000, 'total_paid' => 4000, 'status' => 'completed',
        ]);
        FeePayment::create([
            'admission_id' => $oldAdm->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'receipt_no' => 'RCP-OLD-' . rand(1000, 9999), 'payment_date' => now()->subMonths(6)->toDateString(),
            'amount' => 4000, 'payment_mode' => 'cash',
        ]);

        // New course admission: ₹5,000 net fee, ₹0 paid, Batch A
        $newAdm = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $course2->id, 'batch_id' => $batchA->id,
            'admission_no' => 'ADM-NEW-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 0, 'status' => 'active',
        ]);

        // Newer cancelled admission must NOT replace active admission
        Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-CAN-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 1000, 'net_fee' => 1000, 'total_paid' => 0, 'status' => 'cancelled',
        ]);

        // Materials: Batch A (visible), Batch B (hidden), Batch-neutral (visible)
        StudyMaterial::create([
            'title' => 'Batch A Only PDF', 'slug' => 'ba-' . uniqid(), 'course_id' => $course2->id, 'centre_id' => $ctx['centre']->id,
            'batch_id' => $batchA->id, 'material_type' => 'pdf', 'status' => true,
        ]);
        StudyMaterial::create([
            'title' => 'Batch B Secret PDF', 'slug' => 'bb-' . uniqid(), 'course_id' => $course2->id, 'centre_id' => $ctx['centre']->id,
            'batch_id' => $batchB->id, 'material_type' => 'pdf', 'status' => true,
        ]);
        StudyMaterial::create([
            'title' => 'Batch Neutral PDF', 'slug' => 'bn-' . uniqid(), 'course_id' => $course2->id, 'centre_id' => $ctx['centre']->id,
            'batch_id' => null, 'material_type' => 'pdf', 'status' => true,
        ]);

        $dash = $this->actingAs($stuUser)->get(route('student.dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee('5,000.00', false);
        $dash->assertSee('Batch A Only PDF', false);
        $dash->assertSee('Batch Neutral PDF', false);
        $dash->assertDontSee('Batch B Secret PDF', false);

        $fees = $this->actingAs($stuUser)->get(route('student.fees'));
        $fees->assertStatus(200)->assertSee('5,000.00', false);
    }

    public function test_bug8_pass_fail_pass_correction_reconciles_certificate_and_marksheet_validity(): void
    {
        $ctx = $this->makeContext();
        $centreUser = User::factory()->create(['role' => 'centre', 'centre_id' => $ctx['centre']->id, 'is_active' => true]);
        [, $student] = $this->makeStudent($ctx, 'B8');
        Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B8-' . rand(1000, 9999), 'admission_date' => now()->subMonths(6)->toDateString(),
            'course_fee' => 5000, 'net_fee' => 5000, 'total_paid' => 5000, 'status' => 'active',
        ]);

        $subject = \App\Models\CourseSubject::create([
            'course_id' => $ctx['course']->id, 'subject_code' => 'SUB1', 'subject_name' => 'Fundamentals',
            'theory_max' => 80, 'practical_max' => 20, 'viva_max' => 0, 'total_max' => 100, 'min_pass_marks' => 40,
        ]);

        $exam = Exam::create([
            'course_id' => $ctx['course']->id, 'exam_title' => 'Final Exam', 'exam_code' => 'EX-' . rand(100, 999),
            'session_name' => '2026', 'exam_date' => now()->toDateString(), 'status' => 'published',
        ]);

        // 1. PASS
        $this->actingAs($centreUser)->post(route('centre.exams.marks.store', $exam->id), [
            'student_id' => $student->id,
            'subjects' => [['id' => $subject->id, 'theory_obtained' => 70, 'practical_obtained' => 15, 'viva_obtained' => 0]],
        ])->assertStatus(302);

        $cert = Certificate::where('student_id', $student->id)->first();
        $ms = Marksheet::where('student_id', $student->id)->first();
        $this->assertNotNull($cert);
        $this->assertNotNull($ms);
        $this->assertEquals('issued', $cert->status);
        $this->assertTrue((bool) $ms->is_issued);
        $origCertNo = $cert->certificate_no;

        // 2. FAIL correction -> certificate revoked, marksheet unpublished, public verify shows REVOKED
        $this->actingAs($centreUser)->post(route('centre.exams.marks.store', $exam->id), [
            'student_id' => $student->id,
            'subjects' => [['id' => $subject->id, 'theory_obtained' => 10, 'practical_obtained' => 5, 'viva_obtained' => 0]],
        ])->assertStatus(302);

        $this->assertEquals('revoked', $cert->fresh()->status);
        $this->assertFalse((bool) $ms->fresh()->is_issued);
        $this->get('/verify/cert/' . urlencode($origCertNo))->assertSee('REVOKED', false);

        // 3. PASS correction again -> same certificate/marksheet re-issued (history preserved!)
        $this->actingAs($centreUser)->post(route('centre.exams.marks.store', $exam->id), [
            'student_id' => $student->id,
            'subjects' => [['id' => $subject->id, 'theory_obtained' => 65, 'practical_obtained' => 15, 'viva_obtained' => 0]],
        ])->assertStatus(302);

        $this->assertEquals('issued', $cert->fresh()->status);
        $this->assertEquals($origCertNo, $cert->fresh()->certificate_no);
        $this->assertTrue((bool) $ms->fresh()->is_issued);
        $this->get('/verify/cert/' . urlencode($origCertNo))->assertSee('OFFICIALLY VERIFIED &amp; ACTIVE', false);
    }

    public function test_bug10_and_bug11_mocked_gateway_failure_and_pdf_checkout_order_match_idempotency(): void
    {
        $ctx = $this->makeContext();
        [$stuUser, $student] = $this->makeStudent($ctx, 'B11');
        $adm11 = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B11-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 1000, 'net_fee' => 1000, 'total_paid' => 1000, 'status' => 'active',
        ]);
        FeePayment::create([
            'admission_id' => $adm11->id, 'student_id' => $student->id, 'centre_id' => $ctx['centre']->id,
            'receipt_no' => 'RCP-B11-' . rand(1000, 9999), 'payment_date' => now()->toDateString(),
            'amount' => 1000, 'payment_mode' => 'cash',
        ]);

        $pdf = StudyPdf::create([
            'title' => 'Gateway Test PDF', 'course_id' => $ctx['course']->id, 'price' => 99,
            'drive_url' => 'https://drive.google.com/file/d/1GWFAILTESTID123456/view', 'drive_file_id' => '1GWFAILTESTID123456',
            'is_active' => true, 'approval_status' => 'approved',
        ]);

        config([
            'services.payment.razorpay.key_id' => 'rzp_test_mocked12345',
            'services.payment.razorpay.key_secret' => 'mocked_secret_12345',
        ]);
        Setting::set('razorpay_key_id', 'rzp_test_mocked12345');
        Setting::set('razorpay_key_secret', 'mocked_secret_12345');

        // Bug 11: Mock Razorpay API 500 failure -> StudyPdf checkoutInitiate returns 502 retryable error & NO purchase row
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::sequence()
                ->push(['error' => 'gateway down'], 500)
                ->push(['error' => 'gateway down'], 500)
                ->push(['id' => 'order_rzp_mock_123'], 200),
        ]);

        $failResp = $this->actingAs($stuUser)->postJson("/study/pdf-library/{$pdf->id}/checkout/initiate");
        $failResp->assertStatus(502)->assertJson(['success' => false, 'retryable' => true]);
        $this->assertEquals(0, StudyPdfPurchase::where('study_pdf_id', $pdf->id)->count());

        // Bug 11: PaymentGatewayService::createOrder also throws on gateway failure
        $threw = false;
        try {
            PaymentGatewayService::createOrder(500, 'Test', '9876543210');
        } catch (\RuntimeException $e) {
            $threw = true;
        }
        $this->assertTrue($threw);

        // Bug 10: Mock Razorpay API success -> order ID mismatch rejected, valid signature succeeds, duplicate callback preserves completed status
        $okInit = $this->actingAs($stuUser)->postJson("/study/pdf-library/{$pdf->id}/checkout/initiate");
        $okInit->assertStatus(200)->assertJson(['success' => true, 'order_id' => 'order_rzp_mock_123']);
        $purchaseId = $okInit->json('purchase_id');
        $validSig = hash_hmac('sha256', 'order_rzp_mock_123|pay_mock_123', 'mocked_secret_12345');

        // Mismatched order ID -> 400
        $this->actingAs($stuUser)->postJson("/study/pdf-library/{$pdf->id}/checkout/verify", [
            'purchase_id' => $purchaseId,
            'razorpay_order_id' => 'order_wrong_999',
            'razorpay_payment_id' => 'pay_mock_123',
            'razorpay_signature' => $validSig,
        ])->assertStatus(400);

        // Valid verify + duplicate callback preserves original payment_id
        $this->actingAs($stuUser)->postJson("/study/pdf-library/{$pdf->id}/checkout/verify", [
            'purchase_id' => $purchaseId,
            'razorpay_order_id' => 'order_rzp_mock_123',
            'razorpay_payment_id' => 'pay_mock_123',
            'razorpay_signature' => $validSig,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($stuUser)->postJson("/study/pdf-library/{$pdf->id}/checkout/verify", [
            'purchase_id' => $purchaseId,
            'razorpay_order_id' => 'order_rzp_mock_123',
            'razorpay_payment_id' => 'pay_duplicate_999',
            'razorpay_signature' => $validSig,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertEquals('pay_mock_123', StudyPdfPurchase::find($purchaseId)->payment_id);
    }

    public function test_bug7_locking_fresh_admission_prevents_stale_overpayment_and_reconciles(): void
    {
        $ctx = $this->makeContext();
        [, $student] = $this->makeStudent($ctx, 'B7');
        $admission = Admission::create([
            'student_id' => $student->id, 'centre_id' => $ctx['centre']->id, 'course_id' => $ctx['course']->id,
            'admission_no' => 'ADM-B7-' . rand(1000, 9999), 'admission_date' => now()->toDateString(),
            'course_fee' => 1000, 'net_fee' => 1000, 'total_paid' => 0, 'status' => 'active',
        ]);
        StudentFee::create([
            'student_id' => $student->id, 'admission_id' => $admission->id, 'centre_id' => $ctx['centre']->id,
            'title' => 'Installment 1', 'installment_no' => 1, 'due_date' => now()->toDateString(), 'amount' => 1000, 'paid_amount' => 0, 'status' => 'pending',
        ]);

        // Hold two stale copies of the same Admission (simulating two concurrent requests reading before locking)
        $staleA = Admission::find($admission->id);
        $staleB = Admission::find($admission->id);

        FeeService::collectPayment($staleA, 600.0, 'cash');

        // Second request uses staleB (which still had total_paid=0 in memory) to try paying 600 (total 1200 > 1000)
        $overpaidBlocked = false;
        try {
            FeeService::collectPayment($staleB, 600.0, 'cash');
        } catch (\InvalidArgumentException $e) {
            $overpaidBlocked = true;
        }
        $this->assertTrue($overpaidBlocked);

        // Online gateway reconciliation on remaining ₹400 using staleB
        $txn = \App\Models\OnlineTransaction::create([
            'transaction_id' => 'TXN-B7-' . rand(1000, 9999),
            'order_id' => 'order_b7_' . rand(1000, 9999),
            'student_id' => $student->id,
            'admission_id' => $admission->id,
            'centre_id' => $ctx['centre']->id,
            'payer_name' => $student->full_name,
            'payer_mobile' => $student->mobile,
            'purpose' => 'Course Tuition Fee',
            'amount' => 400,
            'payment_mode' => 'upi',
            'status' => 'initiated',
        ]);

        $sig = PaymentGatewayService::generateSignature($txn->order_id, 'pay_b7_123');
        PaymentGatewayService::reconcilePayment($txn->order_id, 'pay_b7_123', $sig);

        $fresh = $admission->fresh();
        $receiptsSum = (float) FeePayment::where('admission_id', $admission->id)->sum('amount');
        $allocSum = (float) StudentFee::where('admission_id', $admission->id)->sum('paid_amount');

        $this->assertEquals(1000.0, (float) $fresh->total_paid);
        $this->assertEquals('completed', $fresh->status);
        $this->assertEquals(1000.0, $receiptsSum);
        $this->assertEquals(1000.0, $allocSum);
    }
}
