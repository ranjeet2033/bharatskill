<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Centre;
use App\Models\CentreWalletTransaction;
use App\Models\Course;
use App\Models\Enquiry;
use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamResult;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\VerificationLog;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelDashboardController extends Controller
{
    protected function getFranchiseOwnerBranchContext(Request $request): array
    {
        $user = Auth::user();
        $centres = $user->isSuperAdmin()
            ? Centre::orderBy('centre_name')->get()
            : Centre::where('user_id', $user->id)
                ->when($user->centre_id, fn ($q) => $q->orWhere('id', $user->centre_id))
                ->orderBy('centre_name')
                ->get();

        $selectedCentreId = $request->query('centre_id');
        $centre = $selectedCentreId
            ? ($centres->firstWhere('id', (int) $selectedCentreId) ?? $centres->first())
            : ($user->centre ?? $centres->first());

        return [$user, $centres, $centre];
    }

    public function franchiseOwner(Request $request)
    {
        [, $centres, $centre] = $this->getFranchiseOwnerBranchContext($request);

        $staffCount = $centre ? User::where('centre_id', $centre->id)->where('role', 'staff')->count() : 0;
        $studentCount = $centre ? Student::where('centre_id', $centre->id)->count() : 0;
        $admissionCount = $centre ? Admission::where('centre_id', $centre->id)->count() : 0;
        $feeCollected = $centre ? (float) FeePayment::where('centre_id', $centre->id)->sum('amount') : 0.0;
        $walletCredits = $centre ? (float) CentreWalletTransaction::where('centre_id', $centre->id)->where('type', 'credit')->sum('amount') : 0.0;
        $recentAdmissions = $centre ? Admission::with(['student', 'course'])->where('centre_id', $centre->id)->latest()->take(6)->get() : collect();
        $staffList = $centre ? User::where('centre_id', $centre->id)->whereIn('role', ['staff', 'centre', 'franchise_owner'])->get() : collect();

        $renewalDaysLeft = ($centre && $centre->valid_upto) ? now()->diffInDays($centre->valid_upto, false) : null;

        return view('panels.franchise_owner', compact(
            'centres', 'centre', 'staffCount', 'studentCount', 'admissionCount',
            'feeCollected', 'walletCredits', 'recentAdmissions', 'staffList', 'renewalDaysLeft'
        ));
    }

    public function franchiseBranches(Request $request)
    {
        [, $centres, $centre] = $this->getFranchiseOwnerBranchContext($request);
        $centres->loadCount(['students', 'admissions']);

        return view('panels.franchise.branches', compact('centres', 'centre'));
    }

    public function franchiseStudents(Request $request)
    {
        [, $centres, $centre] = $this->getFranchiseOwnerBranchContext($request);
        $students = $centre
            ? Student::with(['admissions.course'])
                ->where('centre_id', $centre->id)
                ->latest('id')
                ->paginate(20)
                ->withQueryString()
            : collect();

        return view('panels.franchise.students', compact('centres', 'centre', 'students'));
    }

    public function franchiseFees(Request $request)
    {
        [, $centres, $centre] = $this->getFranchiseOwnerBranchContext($request);
        $payments = $centre
            ? FeePayment::with(['student', 'admission.course'])
                ->where('centre_id', $centre->id)
                ->latest('id')
                ->paginate(20)
                ->withQueryString()
            : collect();
        $totalCollected = $centre ? (float) FeePayment::where('centre_id', $centre->id)->sum('amount') : 0.0;

        return view('panels.franchise.fees', compact('centres', 'centre', 'payments', 'totalCollected'));
    }

    public function franchiseWallet(Request $request)
    {
        [, $centres, $centre] = $this->getFranchiseOwnerBranchContext($request);
        $wallet = $centre?->wallet;
        $transactions = $centre
            ? CentreWalletTransaction::where('centre_id', $centre->id)
                ->latest('id')
                ->paginate(20)
                ->withQueryString()
            : collect();

        return view('panels.franchise.wallet', compact('centres', 'centre', 'wallet', 'transactions'));
    }

    public function faculty()
    {
        $user = Auth::user();
        $centre = $user->centre ?? ($user->isSuperAdmin() ? Centre::first() : null);
        $centreId = $centre?->id;
        $isScopedFaculty = $user->isStaff() && !$user->isSuperAdmin() && !$user->isCentre() && !$user->isFranchiseOwner();

        $batchesQuery = Batch::with('course')->when($centreId, fn ($q) => $q->where('centre_id', $centreId));
        if ($isScopedFaculty) {
            $batchesQuery->where(function ($q) use ($user) {
                $q->where('faculty_user_id', $user->id)->orWhereNull('faculty_user_id');
            });
        }
        $batches = $centreId ? $batchesQuery->latest()->get() : collect();
        $assignedBatchIds = $batches->pluck('id')->all();

        if ($isScopedFaculty) {
            $studentCount = !empty($assignedBatchIds)
                ? Admission::whereIn('batch_id', $assignedBatchIds)->distinct('student_id')->count('student_id')
                : 0;
        } else {
            $studentCount = $centreId ? Student::where('centre_id', $centreId)->count() : 0;
        }

        $exams = Exam::where('status', '!=', 'cancelled')->latest()->take(6)->get();

        $materials = StudyMaterial::with(['course', 'batch'])
            ->when($centreId, fn ($q) => $q->where('centre_id', $centreId))
            ->when($isScopedFaculty, function ($q) use ($user, $assignedBatchIds) {
                $q->where(function ($sub) use ($user, $assignedBatchIds) {
                    $sub->where('uploaded_by', $user->id);
                    if (!empty($assignedBatchIds)) {
                        $sub->orWhereIn('batch_id', $assignedBatchIds);
                    }
                });
            })
            ->latest()
            ->take(10)
            ->get();

        $submissions = \App\Models\AssignmentSubmission::with(['student', 'material'])
            ->when($centreId, fn ($q) => $q->where('centre_id', $centreId))
            ->when($isScopedFaculty, function ($q) use ($user, $assignedBatchIds) {
                $q->whereHas('material', function ($mq) use ($user, $assignedBatchIds) {
                    $mq->where('uploaded_by', $user->id);
                    if (!empty($assignedBatchIds)) {
                        $mq->orWhereIn('batch_id', $assignedBatchIds);
                    }
                });
            })
            ->latest()
            ->take(10)
            ->get();

        $courses = Course::where('status', true)->orderBy('course_name')->get();

        return view('panels.faculty', compact('centre', 'batches', 'studentCount', 'exams', 'materials', 'submissions', 'courses'));
    }

    public function storeFacultyMaterial(Request $request)
    {
        $user = Auth::user();
        $centre = $user->centre ?? ($user->isSuperAdmin() ? Centre::first() : null);
        if (!$centre) {
            abort(403, 'No academy linked to your faculty account.');
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:191',
            'course_id'     => 'required|exists:courses,id',
            'batch_id'      => 'nullable|exists:batches,id',
            'material_type' => 'required|in:pdf,video,notes,assignment,link',
            'description'   => 'nullable|string',
            'external_url'  => 'nullable|url|max:500',
            'class_link'    => 'nullable|url|max:500',
            'due_date'      => 'nullable|date',
            'status'        => 'nullable|boolean',
            'file'          => 'nullable|file|max:20480',
        ]);

        if (!empty($validated['batch_id'])) {
            $batchQuery = Batch::where('id', $validated['batch_id'])->where('centre_id', $centre->id);
            if ($user->isStaff() && !$user->isSuperAdmin() && !$user->isCentre() && !$user->isFranchiseOwner()) {
                $batchQuery->where(function ($q) use ($user) {
                    $q->where('faculty_user_id', $user->id)->orWhereNull('faculty_user_id');
                });
            }
            if (!$batchQuery->exists()) {
                abort(403, 'Unauthorized: you can only upload materials to your assigned batches.');
            }
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = FileUploadService::uploadMaterial($request->file('file'), 'study_materials/centre_' . $centre->id);
        }

        StudyMaterial::create([
            'title'         => $validated['title'],
            'slug'          => \Illuminate\Support\Str::slug($validated['title']) . '-' . strtolower(\Illuminate\Support\Str::random(6)),
            'course_id'     => $validated['course_id'],
            'batch_id'      => $validated['batch_id'] ?? null,
            'centre_id'     => $centre->id,
            'uploaded_by'   => $user->id,
            'material_type' => $validated['material_type'],
            'description'   => $validated['description'] ?? null,
            'external_url'  => $validated['external_url'] ?? null,
            'class_link'    => $validated['class_link'] ?? null,
            'due_date'      => $validated['due_date'] ?? null,
            'file_path'     => $filePath,
            'status'        => $request->boolean('status', true),
        ]);

        return back()->with('success', 'Study material uploaded for your academy & course (isolated from other academies).');
    }

    public function gradeSubmission(Request $request, \App\Models\AssignmentSubmission $submission)
    {
        $user = Auth::user();
        $centreId = $user->centre_id ?? $user->centre?->id;
        if (!$user->isSuperAdmin() && $submission->centre_id !== $centreId) {
            abort(403, 'Unauthorized: cannot grade submissions from another academy.');
        }

        $submission->loadMissing('material.batch');
        if ($user->isStaff() && !$user->isSuperAdmin() && !$user->isCentre() && !$user->isFranchiseOwner()) {
            $ownsMaterial = $submission->material && $submission->material->uploaded_by === $user->id;
            $ownsBatch = $submission->material?->batch && (
                $submission->material->batch->faculty_user_id === $user->id
                || $submission->material->batch->faculty_user_id === null
            );
            if (!$ownsMaterial && !$ownsBatch) {
                abort(403, 'Unauthorized: you can only grade submissions for your assigned batches or materials.');
            }
        }

        $validated = $request->validate([
            'marks'     => 'required|numeric|min:0|max:1000',
            'max_marks' => 'nullable|numeric|min:1|max:1000',
            'feedback'  => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'marks'     => $validated['marks'],
            'max_marks' => $validated['max_marks'] ?? $submission->max_marks ?? 100,
            'feedback'  => $validated['feedback'] ?? null,
            'graded_by' => $user->id,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Assignment marks and feedback saved.');
    }

    public function examController()
    {
        $totalExams = Exam::count();
        $questionCount = Question::count();
        $publishedResults = ExamResult::where('result_status', 'passed')->count();
        $recheckRequests = ExamResult::with(['student', 'exam', 'course'])
            ->whereNotNull('recheck_status')
            ->latest('recheck_requested_at')
            ->take(10)
            ->get();
        $recentExams = Exam::with('course')->latest()->take(6)->get();

        return view('panels.exam_controller', compact(
            'totalExams', 'questionCount', 'publishedResults', 'recheckRequests', 'recentExams'
        ));
    }

    public function publishExam(Exam $exam)
    {
        $exam->update(['status' => 'published']);
        return back()->with('success', "Exam '{$exam->exam_title}' results published to Student Portal.");
    }

    public function resolveRecheck(Request $request, ExamResult $result)
    {
        $validated = $request->validate([
            'recheck_status'  => 'required|in:reviewed,updated,rejected',
            'recheck_remarks' => 'required|string|max:500',
        ]);

        $result->update($validated);
        return back()->with('success', 'Rechecking request updated.');
    }

    protected function getScopedFacultyContext()
    {
        $user = Auth::user();
        $centre = $user->centre ?? ($user->isSuperAdmin() ? Centre::first() : null);
        $centreId = $centre?->id;
        $isScopedFaculty = $user->isStaff() && !$user->isSuperAdmin() && !$user->isCentre() && !$user->isFranchiseOwner();

        $batchesQuery = Batch::with(['course', 'admissions.student'])
            ->when($centreId, fn ($q) => $q->where('centre_id', $centreId));
        if ($isScopedFaculty) {
            $batchesQuery->where(function ($q) use ($user) {
                $q->where('faculty_user_id', $user->id)->orWhereNull('faculty_user_id');
            });
        }
        $batches = $centreId ? $batchesQuery->latest()->get() : collect();

        return [$user, $centre, $isScopedFaculty, $batches];
    }

    public function facultyBatches()
    {
        [, $centre, , $batches] = $this->getScopedFacultyContext();

        return view('panels.faculty.batches', compact('centre', 'batches'));
    }

    public function facultyAttendance(Request $request)
    {
        [, $centre, , $batches] = $this->getScopedFacultyContext();
        $selectedBatchId = (int) ($request->query('batch_id') ?: ($batches->first()?->id ?? 0));
        $selectedBatch = $batches->firstWhere('id', $selectedBatchId);
        $date = $request->query('date', now()->toDateString());

        $students = collect();
        $existingAttendance = collect();
        if ($selectedBatch) {
            $students = Admission::with('student')
                ->where('batch_id', $selectedBatch->id)
                ->where('status', 'active')
                ->get()
                ->pluck('student')
                ->filter()
                ->values();

            $existingAttendance = Attendance::where('batch_id', $selectedBatch->id)
                ->whereDate('attendance_date', $date)
                ->pluck('status', 'student_id');
        }

        return view('panels.faculty.attendance', compact(
            'centre', 'batches', 'selectedBatch', 'date', 'students', 'existingAttendance'
        ));
    }

    public function facultyMarkAttendance(Request $request, Batch $batch)
    {
        [$user, $centre, $isScopedFaculty] = $this->getScopedFacultyContext();
        if (!$centre || (int) $batch->centre_id !== (int) $centre->id) {
            abort(403, 'Unauthorized batch access.');
        }
        if ($isScopedFaculty && $batch->faculty_user_id !== null && (int) $batch->faculty_user_id !== (int) $user->id) {
            abort(403, 'You can only mark attendance for your assigned batches.');
        }

        $validated = $request->validate([
            'attendance_date' => 'required|date',
            'statuses'        => 'required|array',
            'statuses.*'      => 'required|in:present,absent,late,half_day',
        ]);

        foreach ($validated['statuses'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id'      => (int) $studentId,
                    'batch_id'        => $batch->id,
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'centre_id' => $centre->id,
                    'status'    => $status,
                    'marked_by' => $user->id,
                ]
            );
        }

        return redirect()->route('faculty.attendance', [
            'batch_id' => $batch->id,
            'date'     => $validated['attendance_date'],
        ])->with('success', 'Attendance saved for ' . $batch->batch_name . '.');
    }

    public function facultyMarks(Request $request)
    {
        [, $centre, , $batches] = $this->getScopedFacultyContext();
        $assignedCourseIds = $batches->pluck('course_id')->filter()->unique()->values()->all();
        $exams = Exam::with('course')
            ->where('status', '!=', 'cancelled')
            ->when(!empty($assignedCourseIds), fn ($q) => $q->whereIn('course_id', $assignedCourseIds))
            ->latest()
            ->get();

        $selectedExamId = (int) ($request->query('exam_id') ?: ($exams->first()?->id ?? 0));
        $selectedExam = $exams->firstWhere('id', $selectedExamId);

        $students = collect();
        $existingResults = collect();
        if ($selectedExam && $centre) {
            $batchIds = $batches->pluck('id')->all();
            $students = Admission::with('student')
                ->where('centre_id', $centre->id)
                ->where('course_id', $selectedExam->course_id)
                ->when(!empty($batchIds), fn ($q) => $q->whereIn('batch_id', $batchIds))
                ->get()
                ->pluck('student')
                ->filter()
                ->unique('id')
                ->values();

            $existingResults = ExamResult::where('exam_id', $selectedExam->id)
                ->where('centre_id', $centre->id)
                ->get()
                ->keyBy('student_id');
        }

        return view('panels.faculty.marks', compact(
            'centre', 'exams', 'selectedExam', 'students', 'existingResults'
        ));
    }

    public function facultyStoreMarks(Request $request, Exam $exam)
    {
        [$user, $centre] = $this->getScopedFacultyContext();
        if (!$centre) {
            abort(403, 'No academy linked to your faculty account.');
        }

        $validated = $request->validate([
            'marks'   => 'required|array',
            'marks.*' => 'nullable|numeric|min:0|max:1000',
        ]);

        $maxMarks = (float) ($exam->total_marks ?: 100);
        $passingMarks = (float) ($exam->passing_marks ?: ($maxMarks * 0.4));

        foreach ($validated['marks'] as $studentId => $obtained) {
            if ($obtained === null || $obtained === '') {
                continue;
            }
            $score = (float) $obtained;
            $pct = $maxMarks > 0 ? round(($score / $maxMarks) * 100, 2) : 0;
            $passed = $score >= $passingMarks;

            ExamResult::updateOrCreate(
                [
                    'exam_id'    => $exam->id,
                    'student_id' => (int) $studentId,
                ],
                [
                    'centre_id'            => $centre->id,
                    'course_id'            => $exam->course_id,
                    'total_marks_obtained' => $score,
                    'total_max_marks'      => $maxMarks,
                    'percentage'           => $pct,
                    'grade'                => $pct >= 85 ? 'A+' : ($pct >= 70 ? 'A' : ($pct >= 55 ? 'B' : ($passed ? 'C' : 'F'))),
                    'result_status'        => $passed ? 'passed' : 'failed',
                    'approved_by'          => $user->id,
                    'approved_at'          => now(),
                ]
            );
        }

        return redirect()->route('faculty.marks', ['exam_id' => $exam->id])
            ->with('success', 'Marks saved for ' . $exam->exam_title . '.');
    }

    public function supportDesk()
    {
        $openTickets = SupportTicket::whereIn('status', ['open', 'in_progress'])->count();
        $resolvedTickets = SupportTicket::whereIn('status', ['resolved', 'closed'])->count();
        $newQueries = Enquiry::where('status', 'new')->count();
        $verificationsCount = VerificationLog::count();

        $tickets = SupportTicket::with('user')->latest()->take(8)->get();
        $recentVerifications = VerificationLog::latest()->take(8)->get();
        $dpdpRequests = Enquiry::whereIn('type', ['grievance', 'data_deletion'])->latest()->take(6)->get();

        return view('panels.support_desk', compact(
            'openTickets', 'resolvedTickets', 'newQueries', 'verificationsCount',
            'tickets', 'recentVerifications', 'dpdpRequests'
        ));
    }
}
