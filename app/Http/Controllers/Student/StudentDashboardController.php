<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Marksheet;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Services\StudentMockTestProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student ?? Student::where('user_id', $user->id)->first();

        if (!$student) {
            abort(403, 'No student record found linked to your account. Please contact your study centre.');
        }

        $admission = $student->admissions()->with(['course', 'batch'])->latest()->first();
        $fees = $student->fees()->orderBy('installment_no')->get();
        $payments = $student->payments()->latest()->get();
        $attendances = Attendance::where('student_id', $student->id)->latest()->take(10)->get();
        $certificate = Certificate::where('student_id', $student->id)->where('status', 'issued')->first();
        $marksheet = Marksheet::where('student_id', $student->id)->where('is_issued', true)->first();

        $studyMaterials = collect();
        if ($admission && $admission->course_id) {
            $studyMaterials = StudyMaterial::where(function ($q) use ($student) {
                $q->whereNull('centre_id')->orWhere('centre_id', $student->centre_id);
            })->where('course_id', $admission->course_id)->where('status', true)->get();
        }

        $totalFees = $admission ? (float) ($admission->net_fee ?: $admission->course_fee ?: ($admission->course?->course_fee ?? 0.00)) : 0.00;
        $totalPaid = (float) $student->payments()->sum('amount');
        $totalDues = max(0.00, $totalFees - $totalPaid);

        $mockTestProgress = StudentMockTestProgressService::getProgress($student);

        return view('student.dashboard', compact('student', 'admission', 'fees', 'payments', 'attendances', 'certificate', 'marksheet', 'studyMaterials', 'totalFees', 'totalPaid', 'totalDues', 'mockTestProgress'));
    }

    /**
     * Redirect logged-in student seamlessly to Study Portal (study.bharatskillnova.com) via signed SSO.
     */
    public function redirectToStudyPortal(string $section = 'mock-tests')
    {
        $user = Auth::user();
        $section = in_array($section, ['mock-tests', 'materials', 'pdf-library'], true) ? $section : 'mock-tests';
        $exp = now()->addMinutes(5)->timestamp;
        $payload = "{$user->id}|{$exp}|{$section}";
        $sig = hash_hmac('sha256', $payload, (string) config('app.key'));

        $studyBase = config('bharatskillnova.study_host')
            ? rtrim((string) config('bharatskillnova.destinations.study'), '/')
            : url('/study');

        $ssoUrl = $studyBase . '/sso?' . http_build_query([
            'uid'     => $user->id,
            'exp'     => $exp,
            'section' => $section,
            'sig'     => $sig,
        ]);

        return redirect()->away($ssoUrl);
    }
}
