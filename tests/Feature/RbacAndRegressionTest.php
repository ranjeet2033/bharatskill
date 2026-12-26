<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Marksheet;
use App\Models\Student;
use App\Models\StudyPdf;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RbacAndRegressionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_strict_rbac_matrix_across_all_roles(): void
    {
        $activeCentreId = Centre::where('status', 'active')->value('id') ?? Centre::value('id');

        $superAdmin = User::where('role', 'super_admin')->first() ?? User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $ec = User::where('role', 'exam_controller')->first() ?? User::factory()->create(['role' => 'exam_controller', 'is_active' => true]);
        $faculty = User::where('role', 'staff')->whereNotNull('centre_id')->first() ?? User::factory()->create(['role' => 'staff', 'is_active' => true, 'centre_id' => $activeCentreId]);
        $centreUser = User::where('role', 'centre')->first() ?? User::factory()->create(['role' => 'centre', 'is_active' => true, 'centre_id' => $activeCentreId]);
        $studentUser = User::whereHas('student')->where('role', 'student')->first();

        $student = Student::first();
        $adm = Admission::first();
        $cert = Certificate::first();
        $ms = Marksheet::first();
        $exam = Exam::first();
        $result = ExamResult::first();

        // 1. SUPER ADMIN & ADMIN
        foreach ([$superAdmin, $admin] as $u) {
            $this->actingAs($u)->get('/admin/dashboard')->assertStatus(200);
            $this->actingAs($u)->get('/admin/authority-management')->assertStatus(200);
            $this->actingAs($u)->get('/admin/settings')->assertStatus(200);
            $this->actingAs($u)->get('/admin/study-pdfs')->assertStatus(200);
            $this->actingAs($u)->get('/admin/users/create')->assertStatus(200);
            if ($student) {
                $this->actingAs($u)->get("/admin/students/{$student->id}")->assertStatus(200)->assertSee('Change Date', false);
            }
        }

        // 2. EXAM CONTROLLER — allowed read/print & exam routes, BLOCKED on admin mutations
        $this->actingAs($ec)->get('/exam-controller/dashboard')->assertStatus(200);
        $this->actingAs($ec)->get('/admin/exams')->assertStatus(200);
        $this->actingAs($ec)->get('/admin/exams/questions')->assertStatus(200);
        $this->actingAs($ec)->get('/admin/exams/results')->assertStatus(200);
        if ($result) $this->actingAs($ec)->get("/admin/exams/results/{$result->id}")->assertStatus(200);
        if ($student) {
            $this->actingAs($ec)->get("/admin/students/{$student->id}")->assertStatus(200)->assertDontSee('Change Date', false);
            $this->actingAs($ec)->get("/admin/students/{$student->id}/id-card")->assertStatus(200);
            $this->actingAs($ec)->get("/admin/students/{$student->id}/edit")->assertStatus(403);
        }
        if ($adm) $this->actingAs($ec)->get("/admin/admissions/{$adm->id}/print")->assertStatus(200);
        if ($cert) $this->actingAs($ec)->get("/admin/certificates/{$cert->id}/print")->assertStatus(200);
        if ($ms) $this->actingAs($ec)->get("/admin/marksheets/{$ms->id}/print")->assertStatus(200);

        $this->actingAs($ec)->get('/admin/students/create')->assertStatus(403);
        $this->actingAs($ec)->get('/admin/authority-management')->assertStatus(403);
        $this->actingAs($ec)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($ec)->get('/admin/study-pdfs')->assertStatus(403);
        $this->actingAs($ec)->get('/admin/users/create')->assertStatus(403);

        // 3. FACULTY (staff) — allowed faculty routes, BLOCKED on admin routes
        $this->actingAs($faculty)->get('/faculty/dashboard')->assertStatus(200);
        $this->actingAs($faculty)->get('/faculty/batches')->assertStatus(200);
        $this->actingAs($faculty)->get('/faculty/attendance')->assertStatus(200);
        $this->actingAs($faculty)->get('/faculty/marks')->assertStatus(200);
        $this->actingAs($faculty)->get('/faculty/study-pdfs')->assertStatus(200);
        $this->actingAs($faculty)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($faculty)->get('/admin/study-pdfs')->assertStatus(403);
        $this->actingAs($faculty)->get('/admin/authority-management')->assertStatus(403);

        // 4. CENTRE (Academy Franchise) — allowed centre routes, BLOCKED on admin & backdate
        $this->actingAs($centreUser)->get('/centre/dashboard')->assertStatus(200);
        $this->actingAs($centreUser)->get('/centre/students')->assertStatus(200);
        $this->actingAs($centreUser)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($centreUser)->get('/admin/authority-management')->assertStatus(403);
        if ($adm) {
            $blocked = $this->actingAs($centreUser)->post("/centre/students/{$adm->student_id}/admissions/{$adm->id}/date", [
                'admission_date' => '2020-01-01',
            ]);
            $this->assertTrue(in_array($blocked->getStatusCode(), [403, 404, 405], true));
        }

        // 5. STUDENT — allowed student & PDF library list, BLOCKED on all staff/admin portals
        if ($studentUser) {
            $this->actingAs($studentUser)->get('/student/dashboard')->assertStatus(200);
            $this->actingAs($studentUser)->get('/study/pdf-library')->assertStatus(200);
            $this->actingAs($studentUser)->get('/admin/dashboard')->assertStatus(403);
            $this->actingAs($studentUser)->get('/admin/authority-management')->assertStatus(403);
            $this->actingAs($studentUser)->get('/centre/dashboard')->assertStatus(403);
            $this->actingAs($studentUser)->get('/faculty/dashboard')->assertStatus(403);
            $this->actingAs($studentUser)->get('/exam-controller/dashboard')->assertStatus(403);
        }

        // 6. GUEST — allowed public & study portal, redirected on protected routes
        $this->app['auth']->forgetGuards();
        $this->get('/')->assertStatus(200)->assertSee('bsn-favicon.png', false);
        $this->get('/study')->assertStatus(200)->assertSee('Study Notes / PDF Library', false);
        $this->get('/study/pdf-library')->assertStatus(200);
        $this->get('/admin/dashboard')->assertStatus(302);
        $this->get('/centre/dashboard')->assertStatus(302);
        $this->get('/student/dashboard')->assertStatus(302);
    }
}
