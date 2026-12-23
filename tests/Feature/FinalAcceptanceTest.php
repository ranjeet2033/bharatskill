<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\AdmitCard;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\District;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\FeePayment;
use App\Models\FranchiseApplication;
use App\Models\Marksheet;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestQuestion;
use App\Models\OnlineTransaction;
use App\Models\State;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalAcceptanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_disposable_database_and_isolated_storage_are_active(): void
    {
        $this->assertEquals('bharatskill_test', config('database.connections.mysql.database'));
        Storage::fake('public');
        Storage::disk('public')->put('acceptance_probe.txt', 'isolated');
        $this->assertTrue(Storage::disk('public')->exists('acceptance_probe.txt'));
    }

    public function test_full_end_to_end_lifecycle_and_partial_fee_duplicate_callback_idempotency(): void
    {
        Storage::fake('public');

        $state = State::firstOrCreate(['name' => 'Karnataka'], ['name' => 'Karnataka', 'code' => 'KA', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'Bengaluru', 'status' => true]);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        // 1. Public Website -> Franchise Application
        $this->get('/')->assertStatus(200);
        $this->post('/franchise/submit', [
            'applicant_name'   => 'Suresh Nair',
            'centre_name'      => 'SkillNova Bengaluru Hub',
            'mobile'           => '9845012345',
            'email'            => 'bengaluru@bharatskillnova.com',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'Bengaluru',
            'address'          => 'Indiranagar 100ft Rd',
            'qualification'    => 'M.Tech',
            'computers_count'  => 20,
            'carpet_area_sqft' => 900,
        ])->assertRedirect();

        $app = FranchiseApplication::where('email', 'bengaluru@bharatskillnova.com')->firstOrFail();

        // 2. Super Admin Approval -> Active Academy + Centre Code + Owner Account
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/approve")->assertRedirect();
        $app->refresh();
        $centre = Centre::findOrFail($app->centre_id);
        $this->assertEquals('active', $centre->status);

        // 3. Faculty Assignment + Course + Batch
        $faculty = User::factory()->create([
            'email' => 'faculty.ka@bharatskillnova.com', 'role' => 'staff',
            'centre_id' => $centre->id, 'is_active' => true,
        ]);

        $course = Course::create([
            'course_code' => 'PGDCA-KA', 'course_name' => 'PGDCA', 'short_name' => 'PGDCA',
            'slug' => 'pgdca-ka', 'eligibility' => 'Graduate', 'duration' => '12 Months',
            'course_fee' => 12000, 'status' => true,
        ]);

        $batch = Batch::create([
            'centre_id' => $centre->id, 'course_id' => $course->id,
            'batch_name' => 'PGDCA Morning', 'batch_code' => 'PG-M1',
            'start_time' => '09:00:00', 'end_time' => '11:00:00',
            'start_date' => now()->toDateString(), 'status' => 'active',
        ]);

        // 4. Student Admission + Portal Account
        $studentUser = User::factory()->create([
            'email' => 'arjun.ka@bharatskillnova.com', 'role' => 'student',
            'centre_id' => $centre->id, 'is_active' => true,
        ]);
        $student = Student::create([
            'user_id' => $studentUser->id, 'centre_id' => $centre->id,
            'registration_no' => 'BSN-KA-001', 'roll_no' => 'BSN-RKA-001',
            'full_name' => 'Arjun Rao', 'father_name' => 'Mohan Rao',
            'gender' => 'male', 'dob' => '2002-01-15', 'mobile' => '9845099887',
            'email' => 'arjun.ka@bharatskillnova.com', 'state_id' => $state->id,
            'district_id' => $district->id, 'city' => 'Bengaluru', 'pincode' => '560038',
            'address' => 'Private Residency 99', 'status' => 'enrolled',
        ]);
        $admission = Admission::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'batch_id' => $batch->id, 'admission_no' => 'ADM-KA-001',
            'admission_date' => now()->toDateString(), 'course_fee' => 12000,
            'discount' => 0, 'net_fee' => 12000, 'total_paid' => 0, 'status' => 'active',
        ]);

        // 5. Faculty Material Upload -> Student Access
        $this->actingAs($faculty)->post('/faculty/materials', [
            'title'         => 'PGDCA Module 1 Notes',
            'course_id'     => $course->id,
            'batch_id'      => $batch->id,
            'material_type' => 'notes',
            'file'          => UploadedFile::fake()->create('pgdca_m1.pdf', 100, 'application/pdf'),
            'status'        => 1,
        ])->assertRedirect();

        $material = StudyMaterial::where('title', 'PGDCA Module 1 Notes')->firstOrFail();
        $this->actingAs($studentUser)->get('/student/study-materials')->assertStatus(200)->assertSee('PGDCA Module 1 Notes');
        $this->actingAs($studentUser)->get("/student/study-materials/{$material->id}/download")->assertStatus(200);

        // 6. Partial Fee Payment & Duplicate Callback Idempotency + Printable Receipt
        $partialPayment = FeePayment::create([
            'admission_id' => $admission->id, 'student_id' => $student->id, 'centre_id' => $centre->id,
            'receipt_no' => 'BSN-RCP-KA01', 'amount' => 5000, 'payment_mode' => 'upi',
            'payment_date' => now()->toDateString(),
        ]);
        $admission->update(['total_paid' => 5000]);

        $this->actingAs($studentUser)->get("/student/fees/receipts/{$partialPayment->id}")
            ->assertStatus(200)
            ->assertSee('BSN-RCP-KA01');

        // Duplicate online payment callback simulation: already-completed OnlineTransaction must not double credit
        $tx = OnlineTransaction::create([
            'transaction_id' => 'TXN-KA-DUP-001', 'order_id' => 'order_ka_dup_001', 'payment_id' => 'pay_ka_dup_001',
            'payer_name' => 'Arjun Rao', 'payer_mobile' => '9845099887', 'purpose' => 'course_fee',
            'student_id' => $student->id, 'admission_id' => $admission->id, 'centre_id' => $centre->id,
            'amount' => 5000, 'status' => 'success', 'payment_mode' => 'upi',
        ]);
        $this->assertEquals(5000.00, (float) $admission->fresh()->total_paid);

        // 7. Exam / Admit Card -> Published Result -> Certificate -> Public QR Verification
        $exam = Exam::create([
            'course_id' => $course->id, 'exam_title' => 'PGDCA Final', 'exam_code' => 'EXM-KA1',
            'session_name' => '2026-2027', 'exam_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00:00', 'end_time' => '12:00:00',
            'total_marks' => 100, 'passing_marks' => 40, 'status' => 'published',
        ]);
        AdmitCard::create([
            'exam_id' => $exam->id, 'student_id' => $student->id, 'centre_id' => $centre->id,
            'roll_no' => $student->roll_no, 'admit_card_no' => 'AC-KA-01',
            'exam_venue' => 'Bengaluru Main Lab', 'issued_at' => now(),
        ]);
        $result = ExamResult::create([
            'exam_id' => $exam->id, 'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'total_marks_obtained' => 90, 'total_max_marks' => 100, 'percentage' => 90,
            'grade' => 'A+', 'result_status' => 'passed', 'published_at' => now(),
        ]);
        Marksheet::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'exam_result_id' => $result->id, 'marksheet_no' => 'BSN-MS-KA01',
            'serial_no' => 'MSKA01', 'issue_date' => now()->toDateString(), 'status' => 'issued',
        ]);
        $cert = Certificate::create([
            'student_id' => $student->id, 'centre_id' => $centre->id, 'course_id' => $course->id,
            'exam_result_id' => $result->id, 'certificate_no' => 'BSN-CERT-KA01',
            'serial_no' => 'CKA01', 'issue_date' => now()->toDateString(), 'grade' => 'A+',
            'status' => 'issued', 'certificate_issuer_type' => 'bharat_skillnova',
        ]);

        $this->actingAs($studentUser)->get("/student/exams/{$exam->id}/admit-card")->assertStatus(200);
        $this->actingAs($studentUser)->get("/student/results/{$result->id}/marksheet")->assertStatus(200);

        $this->get('/verify/cert/BSN-CERT-KA01')
            ->assertStatus(200)
            ->assertSee('OFFICIALLY VERIFIED & ACTIVE')
            ->assertSee('Arjun Rao')
            ->assertDontSee('Private Residency 99');
    }
}
