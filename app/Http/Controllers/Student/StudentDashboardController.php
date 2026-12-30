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

        $admission = $student->admissions()
            ->with(['course', 'batch'])
            ->whereIn('status', ['active', 'enrolled'])
            ->latest('id')
            ->first()
            ?? $student->admissions()->with(['course', 'batch'])->where('status', '!=', 'cancelled')->latest('id')->first()
            ?? $student->admissions()->with(['course', 'batch'])->latest('id')->first();

        $fees = $admission ? $admission->fees()->orderBy('installment_no')->get() : collect();
        $payments = $admission ? $admission->payments()->latest()->get() : collect();
        $attendances = Attendance::where('student_id', $student->id)->latest()->take(10)->get();
        $certificate = Certificate::where('student_id', $student->id)->where('status', 'issued')->first();
        $marksheet = Marksheet::where('student_id', $student->id)->where('is_issued', true)->first();

        $studyMaterials = collect();
        if ($admission && $admission->course_id) {
            $enrolledBatchIds = $student->admissions()->pluck('batch_id')->filter()->unique()->values()->toArray();
            $studyMaterials = StudyMaterial::where(function ($q) use ($student) {
                $q->whereNull('centre_id')->orWhere('centre_id', $student->centre_id);
            })->where('course_id', $admission->course_id)
              ->where(function ($q) use ($enrolledBatchIds) {
                  $q->whereNull('batch_id');
                  if (!empty($enrolledBatchIds)) {
                      $q->orWhereIn('batch_id', $enrolledBatchIds);
                  }
              })
              ->where('status', true)->get();
        }

        $totalFees = $admission ? (float) ($admission->net_fee ?: $admission->course_fee ?: ($admission->course?->course_fee ?? 0.00)) : 0.00;
        $paymentsSum = $admission ? (float) $admission->payments()->sum('amount') : 0.00;
        $totalPaid = $admission ? max((float) $admission->total_paid, $paymentsSum) : 0.00;
        $totalDues = max(0.00, $totalFees - $totalPaid);

        $mockTestProgress = StudentMockTestProgressService::getProgress($student);

        return view('student.dashboard', compact('student', 'admission', 'fees', 'payments', 'attendances', 'certificate', 'marksheet', 'studyMaterials', 'totalFees', 'totalPaid', 'totalDues', 'mockTestProgress'));
    }

    /**
     * Resolve Study Portal base URL reliably (uses dedicated study subdomain when configured).
     */
    public static function resolveStudyBaseUrl(): string
    {
        $configured = rtrim((string) config('bharatskillnova.destinations.study'), '/');
        $configuredHost = parse_url($configured, PHP_URL_HOST);
        $currentHost = request()?->getHost();

        if (
            config('bharatskillnova.study_host')
            || (!empty($configuredHost) && !empty($currentHost) && strtolower($configuredHost) !== strtolower($currentHost) && !str_ends_with(parse_url($configured, PHP_URL_PATH) ?: '', '/study'))
        ) {
            return $configured;
        }

        return url('/study');
    }

    /**
     * Redirect logged-in student seamlessly to Study Portal (study.bharatskillnova.com) via signed SSO.
     */
    public function redirectToStudyPortal(\Illuminate\Http\Request $request, string $section = 'mock-tests')
    {
        $user = Auth::user();
        $allowedSections = ['mock-tests', 'mock-test', 'mock-test-result', 'materials', 'pdf-library', 'note'];
        $section = in_array($section, $allowedSections, true) ? $section : 'mock-tests';
        $testId = (int) $request->query('test_id', 0);
        $materialId = (int) $request->query('material_id', 0);
        $attemptId = (int) $request->query('attempt_id', 0);
        $exp = now()->addMinutes(5)->timestamp;

        $payload = "{$user->id}|{$exp}|{$section}|{$testId}";
        if ($materialId > 0 || $attemptId > 0) {
            $payload .= "|{$materialId}|{$attemptId}";
        }
        $sig = hash_hmac('sha256', $payload, (string) config('app.key'));

        $studyBase = self::resolveStudyBaseUrl();

        $ssoUrl = $studyBase . '/sso?' . http_build_query(array_filter([
            'uid'         => $user->id,
            'exp'         => $exp,
            'section'     => $section,
            'test_id'     => $testId > 0 ? $testId : null,
            'material_id' => $materialId > 0 ? $materialId : null,
            'attempt_id'  => $attemptId > 0 ? $attemptId : null,
            'sig'         => $sig,
        ], fn ($v) => $v !== null));

        return redirect()->away($ssoUrl);
    }
}
