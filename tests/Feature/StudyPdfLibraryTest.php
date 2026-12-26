<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Course;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\StudyPdf;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StudyPdfLibraryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_google_drive_url_conversion(): void
    {
        $this->assertEquals('1AbCdEfGhIjKlMnOpQrStUv', StudyPdf::extractDriveFileId('https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUv/view?usp=sharing'));
        $this->assertEquals('1AbCdEfGhIjKlMnOpQrStUv', StudyPdf::extractDriveFileId('https://drive.google.com/open?id=1AbCdEfGhIjKlMnOpQrStUv'));
        $this->assertEquals('1AbCdEfGhIjKlMnOpQrStUv', StudyPdf::extractDriveFileId('https://drive.google.com/uc?export=download&id=1AbCdEfGhIjKlMnOpQrStUv'));
        $this->assertNull(StudyPdf::extractDriveFileId('not-a-link'));
    }

    public function test_all_four_access_conditions_and_security(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $course = Course::first();
        $this->assertNotNull($admin);
        $this->assertNotNull($course);

        // Admin adds a Google Drive PDF
        $driveUrl = 'https://drive.google.com/file/d/1TESTFILEID1234567890/view?usp=sharing';
        $this->actingAs($admin)->post('/admin/study-pdfs', [
            'title'        => 'MS Word Chapter 1 Notes',
            'course_id'    => $course->id,
            'subject_name' => 'MS Office',
            'chapter_name' => 'Chapter 1',
            'drive_url'    => $driveUrl,
            'is_active'    => 1,
        ])->assertStatus(302);

        $pdf = StudyPdf::where('title', 'MS Word Chapter 1 Notes')->first();
        $this->assertNotNull($pdf);
        $this->assertEquals('1TESTFILEID1234567890', $pdf->drive_file_id);
        $this->assertEquals('https://drive.google.com/file/d/1TESTFILEID1234567890/preview', $pdf->preview_url);

        // CONDITION 1: Guest Login -> sees list, NO Drive URL leaked, blocked on unlock/view
        $guestList = $this->get('/study/pdf-library?all=1');
        $guestList->assertStatus(200);
        $guestList->assertSee('MS Word Chapter 1 Notes', false);
        $guestList->assertSee('Guest View (Login Required)', false);
        $guestList->assertDontSee('1TESTFILEID1234567890', false);
        $guestList->assertDontSee($driveUrl, false);
        $this->post("/study/pdf-library/{$pdf->id}/unlock", ['dob' => '01-01-2000'])->assertRedirect(route('study.login'));
        $this->get("/study/pdf-library/{$pdf->id}/view")->assertRedirect(route('study.login'));

        // Prepare Fee Pending student & Fee Paid student
        $baseStudent = Student::with('admissions')->first();
        $this->assertNotNull($baseStudent);

        $pendingUser = User::factory()->create(['role' => 'student', 'is_active' => true]);
        $pendingStudent = $baseStudent->replicate(['roll_no', 'registration_no', 'email', 'mobile', 'user_id', 'verification_token']);
        $pendingStudent->user_id = $pendingUser->id;
        $pendingStudent->roll_no = 'TST-P-' . rand(1000, 9999);
        $pendingStudent->registration_no = 'REG-P-' . rand(1000, 9999);
        $pendingStudent->dob = '2005-08-15';
        $pendingStudent->email = 'pending_' . uniqid() . '@test.com';
        $pendingStudent->mobile = '9' . rand(100000000, 999999999);
        $pendingStudent->save();
        Admission::create([
            'student_id' => $pendingStudent->id,
            'centre_id' => $baseStudent->centre_id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-P-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 0,
            'status' => 'active',
        ]);

        // CONDITION 2: Registered + Fee Pending -> locked, exact fee message, NO DOB popup
        $pList = $this->actingAs($pendingUser)->get('/study/pdf-library');
        $pList->assertStatus(200);
        $pList->assertSee('Fee Pending / Due', false);
        $pList->assertSee('Please clear your fees to access study notes.', false);
        $pList->assertDontSee('dobUnlockModal', false);
        $pList->assertDontSee('1TESTFILEID1234567890', false);
        $this->actingAs($pendingUser)
            ->post("/study/pdf-library/{$pdf->id}/unlock", ['dob' => '15-08-2005'])
            ->assertRedirect(route('study.pdf-library.index'))
            ->assertSessionHas('error', 'Please clear your fees to access study notes.');

        // Fee Paid student
        $paidUser = User::factory()->create(['role' => 'student', 'is_active' => true]);
        $paidStudent = $baseStudent->replicate(['roll_no', 'registration_no', 'email', 'mobile', 'user_id', 'verification_token']);
        $paidStudent->user_id = $paidUser->id;
        $paidStudent->roll_no = 'TST-OK-' . rand(1000, 9999);
        $paidStudent->registration_no = 'REG-OK-' . rand(1000, 9999);
        $paidStudent->full_name = 'Aarav Test Student';
        $paidStudent->dob = '2008-08-15';
        $paidStudent->email = 'paid_' . uniqid() . '@test.com';
        $paidStudent->mobile = '8' . rand(100000000, 999999999);
        $paidStudent->save();
        $paidAdm = Admission::create([
            'student_id' => $paidStudent->id,
            'centre_id' => $baseStudent->centre_id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-OK-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'net_fee' => 5000,
            'total_paid' => 5000,
            'status' => 'active',
        ]);
        FeePayment::create([
            'admission_id' => $paidAdm->id,
            'student_id' => $paidStudent->id,
            'centre_id' => $baseStudent->centre_id,
            'receipt_no' => 'RCP-T-' . rand(10000, 99999),
            'payment_date' => now()->toDateString(),
            'amount' => 5000,
            'payment_mode' => 'cash',
        ]);

        // Fee Paid sees green badge & DOB modal, NO raw Drive URL in list
        $okList = $this->actingAs($paidUser)->get('/study/pdf-library');
        $okList->assertStatus(200);
        $okList->assertSee('Fee Paid', false);
        $okList->assertSee('dobUnlockModal', false);
        $okList->assertSee('DD-MM-YYYY', false);
        $okList->assertDontSee('1TESTFILEID1234567890', false);

        // CONDITION 3: Registered + Fee Paid + Wrong DOB (also another student's DOB) -> blocked
        $this->actingAs($paidUser)
            ->post("/study/pdf-library/{$pdf->id}/unlock", ['dob' => '15-08-2005'])
            ->assertRedirect(route('study.pdf-library.index'))
            ->assertSessionHas('error');

        $this->actingAs($paidUser)->get("/study/pdf-library/{$pdf->id}/view")
            ->assertRedirect(route('study.pdf-library.index'));

        // CONDITION 4: Registered + Fee Paid + Correct DOB -> opens viewer with watermark
        $this->actingAs($paidUser)
            ->post("/study/pdf-library/{$pdf->id}/unlock", ['dob' => '15-08-2008'])
            ->assertRedirect(route('study.pdf-library.view', $pdf->id));

        $viewer = $this->actingAs($paidUser)->get("/study/pdf-library/{$pdf->id}/view");
        $viewer->assertStatus(200);
        $viewer->assertSee('https://drive.google.com/file/d/1TESTFILEID1234567890/preview', false);
        $viewer->assertSee('Bharat SkillNova &bull; Aarav Test Student &bull; ' . $paidStudent->registration_no, false);
        $viewer->assertSee('oncontextmenu="return false;"', false);

        // Admin ON/OFF toggle hides PDF
        $this->actingAs($admin)->post("/admin/study-pdfs/{$pdf->id}/toggle")->assertStatus(302);
        $this->assertFalse($pdf->fresh()->is_active);
        $this->actingAs($paidUser)->get("/study/pdf-library/{$pdf->id}/view")->assertStatus(404);
    }

    public function test_faculty_pdf_requires_admin_approval(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $faculty = User::where('role', 'staff')->whereNotNull('centre_id')->first()
            ?? User::factory()->create(['role' => 'staff', 'is_active' => true, 'centre_id' => \App\Models\Centre::where('status', 'active')->value('id')]);
        $course = Course::first();

        $this->actingAs($faculty)->post('/faculty/study-pdfs', [
            'title'        => 'Faculty Excel Formulas PDF',
            'course_id'    => $course->id,
            'subject_name' => 'MS Excel',
            'chapter_name' => 'Chapter 2',
            'drive_url'    => 'https://drive.google.com/file/d/1FACULTYPDFID987654321/view',
        ])->assertStatus(302);

        $fPdf = StudyPdf::where('title', 'Faculty Excel Formulas PDF')->first();
        $this->assertNotNull($fPdf);
        $this->assertEquals('pending', $fPdf->approval_status);

        // Hidden from Study Portal before approval
        $this->get('/study/pdf-library?all=1')->assertDontSee('Faculty Excel Formulas PDF', false);

        // Admin approves -> now visible
        $this->actingAs($admin)->post("/admin/study-pdfs/{$fPdf->id}/approve")->assertStatus(302);
        $this->assertEquals('approved', $fPdf->fresh()->approval_status);
        $this->get('/study/pdf-library?all=1')->assertSee('Faculty Excel Formulas PDF', false);

        // Admin & Faculty pages render cleanly
        $this->actingAs($admin)->get('/admin/study-pdfs')->assertStatus(200);
        $this->actingAs($faculty)->get('/faculty/study-pdfs')->assertStatus(200);

        // Admin edit, reject & delete work cleanly
        $this->actingAs($admin)->put("/admin/study-pdfs/{$fPdf->id}", [
            'title' => 'Faculty Excel Formulas PDF v2',
            'course_id' => $course->id,
            'subject_name' => 'MS Excel',
            'chapter_name' => 'Chapter 2',
            'drive_url' => 'https://drive.google.com/file/d/1FACULTYPDFID987654321/view',
            'is_active' => 1,
        ])->assertStatus(302);
        $this->assertEquals('Faculty Excel Formulas PDF v2', $fPdf->fresh()->title);

        $this->actingAs($admin)->post("/admin/study-pdfs/{$fPdf->id}/reject")->assertStatus(302);
        $this->assertEquals('rejected', $fPdf->fresh()->approval_status);

        $this->actingAs($admin)->delete("/admin/study-pdfs/{$fPdf->id}")->assertStatus(302);
        $this->assertNull(StudyPdf::find($fPdf->id));
    }

    public function test_paid_google_drive_pdf_checkout_and_dob_unlock(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $course = Course::first();

        // Admin adds a PAID PDF (₹99)
        $this->actingAs($admin)->post('/admin/study-pdfs', [
            'title'        => 'Premium Tally Notes PDF',
            'course_id'    => $course->id,
            'subject_name' => 'Tally Prime',
            'chapter_name' => 'Master Guide',
            'price'        => 99,
            'drive_url'    => 'https://drive.google.com/file/d/1PAIDTALLYPDF999999999/view',
            'is_active'    => 1,
        ])->assertStatus(302);

        $paidPdf = StudyPdf::where('title', 'Premium Tally Notes PDF')->first();
        $this->assertNotNull($paidPdf);
        $this->assertTrue($paidPdf->isPaid());
        $this->assertEquals(99.0, (float) $paidPdf->price);

        // Prepare Fee Paid student
        $baseStudent = Student::with('admissions')->first();
        $stuUser = User::factory()->create(['role' => 'student', 'is_active' => true]);
        $student = $baseStudent->replicate(['roll_no', 'registration_no', 'email', 'mobile', 'user_id', 'verification_token']);
        $student->user_id = $stuUser->id;
        $student->roll_no = 'TST-PD-' . rand(1000, 9999);
        $student->registration_no = 'REG-PD-' . rand(1000, 9999);
        $student->full_name = 'Paid Buyer';
        $student->dob = '2004-05-10';
        $student->email = 'buyer_' . uniqid() . '@test.com';
        $student->mobile = '7' . rand(100000000, 999999999);
        $student->save();
        $adm = Admission::create([
            'student_id' => $student->id,
            'centre_id' => $baseStudent->centre_id,
            'course_id' => $course->id,
            'admission_no' => 'ADM-PD-' . rand(10000, 99999),
            'admission_date' => now()->toDateString(),
            'course_fee' => 1000,
            'net_fee' => 1000,
            'total_paid' => 1000,
            'status' => 'active',
        ]);
        FeePayment::create([
            'admission_id' => $adm->id,
            'student_id' => $student->id,
            'centre_id' => $baseStudent->centre_id,
            'receipt_no' => 'RCP-PD-' . rand(10000, 99999),
            'payment_date' => now()->toDateString(),
            'amount' => 1000,
            'payment_mode' => 'upi',
        ]);

        // Blocked even with correct DOB before purchasing
        $this->actingAs($stuUser)
            ->post("/study/pdf-library/{$paidPdf->id}/unlock", ['dob' => '10-05-2004'])
            ->assertRedirect(route('study.pdf-library.index'))
            ->assertSessionHas('error');

        // UI shows price ₹99
        $this->actingAs($stuUser)->get('/study/pdf-library')
            ->assertStatus(200)
            ->assertSee('₹99', false);

        // Initiate checkout
        $init = $this->actingAs($stuUser)->postJson("/study/pdf-library/{$paidPdf->id}/checkout/initiate");
        $init->assertStatus(200)->assertJson(['success' => true]);
        $purchaseId = $init->json('purchase_id');
        $orderId = $init->json('order_id');

        // Verify payment (sandbox)
        $verify = $this->actingAs($stuUser)->postJson("/study/pdf-library/{$paidPdf->id}/checkout/verify", [
            'purchase_id' => $purchaseId,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => 'pay_sandbox_test123',
        ]);
        $verify->assertStatus(200)->assertJson(['success' => true]);
        $this->assertTrue($paidPdf->isPurchasedByStudent($student->id));

        // Now unlock with correct DOB -> opens watermarked Google Drive viewer
        $this->actingAs($stuUser)
            ->post("/study/pdf-library/{$paidPdf->id}/unlock", ['dob' => '10-05-2004'])
            ->assertRedirect(route('study.pdf-library.view', $paidPdf->id));

        $this->actingAs($stuUser)->get("/study/pdf-library/{$paidPdf->id}/view")
            ->assertStatus(200)
            ->assertSee('https://drive.google.com/file/d/1PAIDTALLYPDF999999999/preview', false)
            ->assertSee('Bharat SkillNova &bull; Paid Buyer &bull; ' . $student->registration_no, false);
    }
}
