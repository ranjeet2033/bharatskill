<?php

namespace App\Http\Controllers;

use App\Models\Admission;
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
    public function franchiseOwner(Request $request)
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
