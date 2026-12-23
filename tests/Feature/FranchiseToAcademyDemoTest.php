<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\Enquiry;
use App\Models\FeePayment;
use App\Models\FranchiseApplication;
use App\Models\PaymentReceipt;
use App\Models\Role;
use App\Models\State;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FranchiseToAcademyDemoTest extends TestCase
{
    use DatabaseTransactions;

    public function test_complete_franchise_to_academy_and_student_fee_demo(): void
    {
        Storage::fake('public');

        $state = State::firstOrCreate(['name' => 'Uttar Pradesh'], ['name' => 'Uttar Pradesh', 'code' => 'UP', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'Lucknow', 'status' => true]);

        $cat = CourseCategory::create(['name' => 'Computer & IT', 'slug' => 'it-demo-e2e', 'status' => true]);
        $course = Course::create([
            'category_id' => $cat->id,
            'course_code' => 'ADCA-E2E',
            'course_name' => 'Advance Diploma in Computer Application',
            'short_name' => 'ADCA',
            'slug' => 'adca-demo-e2e',
            'eligibility' => '12th Pass',
            'duration' => '12 Months',
            'course_fee' => 12000,
            'status' => true,
        ]);

        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin'], ['display_name' => 'Super Admin']);
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'sa.e2e@bharatskillnova.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $superAdmin->roles()->sync([$superAdminRole->id]);

        // 1. Public Franchise Application Submission
        $this->post('/franchise/submit', [
            'applicant_name'   => 'Rajeshwari Devi',
            'centre_name'      => 'SkillNova Lucknow Hub',
            'mobile'           => '9839011223',
            'email'            => 'lucknow.hub@bharatskillnova.com',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'Lucknow',
            'address'          => 'Hazratganj',
            'qualification'    => 'MCA',
            'computers_count'  => 20,
            'carpet_area_sqft' => 800,
            'dpdp_consent'     => '1',
            'documents'        => [UploadedFile::fake()->create('centre_proof.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('franchise.status'));

        $app = FranchiseApplication::where('email', 'lucknow.hub@bharatskillnova.com')->firstOrFail();
        $this->assertEquals('documents_uploaded', $app->workflow_stage);

        // 2. Super Admin Requests Missing Documents -> Applicant Sees & Uploads
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/missing-documents", [
            'missing_documents_note' => 'Please upload Fire NOC & Lab Layout.',
        ])->assertRedirect();

        $this->post('/franchise-status', ['search_query' => $app->application_no])
            ->assertOk()
            ->assertSee('Action Required — Missing Documents')
            ->assertSee('Please upload Fire NOC');

        $this->post("/franchise-status/{$app->application_no}/upload-missing", [
            'documents' => [UploadedFile::fake()->create('fire_noc.pdf', 100, 'application/pdf')],
        ])->assertOk();
        $this->assertEquals('documents_uploaded', $app->fresh()->workflow_stage);

        // 3. Approval + Idempotency + Agreement -> Fee -> Training -> Activation
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/approve")->assertRedirect();
        $app->refresh();
        $centre = Centre::findOrFail($app->centre_id);

        // Duplicate approval creates NO duplicate centre/user/code
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/approve")->assertRedirect();
        $this->assertEquals(1, Centre::where('email', 'lucknow.hub@bharatskillnova.com')->count());
        $this->assertEquals(1, User::where('email', 'lucknow.hub@bharatskillnova.com')->count());

        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/advance-stage", ['stage' => 'agreement_signed'])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/advance-stage", ['stage' => 'fee_recorded', 'franchise_fee_amount' => 25000])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/advance-stage", ['stage' => 'training_completed'])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app->id}/advance-stage", ['stage' => 'activated'])->assertRedirect();

        $this->assertEquals('activated', $app->fresh()->workflow_stage);

        // 4. Franchise Owner Dashboard & Centre Locator Visibility
        $ownerUser = User::where('email', 'lucknow.hub@bharatskillnova.com')->firstOrFail();
        $this->actingAs($ownerUser)
            ->get('/franchise-owner/dashboard')
            ->assertOk()
            ->assertSee($centre->centre_code);

        $this->get('/search_centre?keyword=' . $centre->centre_code)
            ->assertOk()
            ->assertSee('SkillNova Lucknow Hub');

        // 5. Suspended Centre Case (blocks panel & hides from locator, then reactivate)
        $this->actingAs($superAdmin)->post("/admin/centres/{$centre->id}/toggle-status", ['status' => 'suspended'])->assertRedirect();
        $this->assertEquals('suspended', $centre->fresh()->status);

        $ownerUser->refresh();
        $this->actingAs($ownerUser)->get('/centre/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/search_centre?keyword=' . $centre->centre_code)
            ->assertOk()
            ->assertDontSee('SkillNova Lucknow Hub');

        $this->actingAs($superAdmin)->post("/admin/centres/{$centre->id}/toggle-status", ['status' => 'active'])->assertRedirect();
        $ownerUser->refresh();

        // 6. Academy Enquiry -> Follow-up -> Convert -> Admission -> Batch -> Partial Fee -> Receipt -> Student Verification
        $enquiry = Enquiry::create([
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'name' => 'Rohan Verma',
            'mobile' => '9839099887',
            'email' => 'rohan.e2e@bharatskillnova.com',
            'subject' => 'ADCA Admission Enquiry',
            'message' => 'Interested in morning batch',
            'status' => 'new',
        ]);

        $this->actingAs($ownerUser)->post("/centre/enquiries/{$enquiry->id}/status", ['status' => 'contacted'])->assertRedirect();
        $this->actingAs($ownerUser)->post("/centre/enquiries/{$enquiry->id}/status", ['status' => 'converted'])->assertRedirect();
        $this->assertEquals('converted', $enquiry->fresh()->status);

        $batch = Batch::create([
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'batch_name' => 'ADCA Morning 09AM',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'days' => 'Mon-Sat',
            'status' => 'active',
        ]);

        // Ensure Academy Wallet has sufficient balance for admission deduction
        \App\Models\CentreWallet::where('centre_id', $centre->id)->update([
            'balance' => 5000,
            'total_credited' => 5000,
        ]);

        $this->actingAs($ownerUser)->post('/centre/students', [
            'full_name' => 'Rohan Verma',
            'father_name' => 'Suresh Verma',
            'dob' => '2003-04-12',
            'gender' => 'male',
            'mobile' => '9839099887',
            'email' => 'rohan.e2e@bharatskillnova.com',
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => 'Lucknow',
            'pincode' => '226001',
            'address' => 'Gomti Nagar',
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'course_fee' => 12000,
            'discount_amount' => 0,
            'initial_paid' => 0,
            'payment_mode' => 'cash',
        ])->assertRedirect();

        $student = Student::where('email', 'rohan.e2e@bharatskillnova.com')->firstOrFail();
        $admission = Admission::where('student_id', $student->id)->firstOrFail();
        $this->assertEquals($batch->id, $admission->batch_id);
        $this->assertNotNull($student->user_id);

        // Collect Partial Fee (4000 out of 12000)
        $this->actingAs($ownerUser)->post('/centre/fees', [
            'admission_id' => $admission->id,
            'amount' => 4000,
            'payment_mode' => 'cash',
            'payment_date' => now()->toDateString(),
            'remarks' => 'First Instalment',
        ])->assertRedirect();

        $payment = FeePayment::where('admission_id', $admission->id)->firstOrFail();
        $receipt = PaymentReceipt::where('fee_payment_id', $payment->id)->firstOrFail();
        $this->assertEquals(4000.00, (float) $admission->fresh()->total_paid);

        // Academy Printable Receipt
        $this->actingAs($ownerUser)
            ->get(route('centre.fees.receipt', $payment->id))
            ->assertOk()
            ->assertSee($receipt->receipt_no)
            ->assertSee('4,000.00');

        // Student Logs In via Registration No & Verifies Balance + Exact Same Receipt
        $this->post('/logout');
        $this->post('/student/login', [
            'login_id' => $student->registration_no,
            'password' => '9839099887',
        ])->assertRedirect('/student/dashboard');

        $this->get('/student/fees')
            ->assertOk()
            ->assertSee('4,000.00')
            ->assertSee('12,000.00');

        $this->get("/student/fees/receipts/{$payment->id}")
            ->assertOk()
            ->assertSee($receipt->receipt_no)
            ->assertSee('4,000.00');
    }
}
