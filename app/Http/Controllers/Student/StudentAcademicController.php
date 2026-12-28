<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AdmitCard;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\StudyMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentAcademicController extends Controller
{
    use HasStudentContext;

    /**
     * Display accessible study materials for the enrolled student.
     */
    public function studyMaterials(Request $request)
    {
        $student = $this->getStudent($request);
        $admission = $this->getActiveAdmission($student);
        $enrolledCourseIds = $student->admissions()->pluck('course_id')->filter()->unique()->values()->toArray();
        $enrolledBatchIds = $student->admissions()->pluck('batch_id')->filter()->unique()->values()->toArray();

        $query = StudyMaterial::query()->where('status', true);

        // Strict Course Isolation: only student's enrolled courses
        if (!empty($enrolledCourseIds)) {
            $query->whereIn('course_id', $enrolledCourseIds);
        } else {
            $query->whereRaw('1 = 0');
        }

        // Strict Batch Isolation: materials assigned to a specific batch only show to students in that batch
        $query->where(function ($q) use ($enrolledBatchIds) {
            $q->whereNull('batch_id');
            if (!empty($enrolledBatchIds)) {
                $q->orWhereIn('batch_id', $enrolledBatchIds);
            }
        });

        // Strict Academy Isolation: only student's own academy or global (null) materials
        if ($student->centre_id) {
            $query->where(function ($q) use ($student) {
                $q->where('centre_id', $student->centre_id)
                  ->orWhereNull('centre_id');
            });
        } else {
            $query->whereNull('centre_id');
        }

        if ($request->filled('type')) {
            $query->where('material_type', $request->query('type'));
        }

        if ($request->filled('search')) {
            $term = '%' . trim($request->query('search')) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        $materials = $query->with(['course', 'subject', 'batch', 'submissions'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('student.academic.materials', compact('student', 'admission', 'materials'));
    }

    /**
     * Download or redirect to a study material with strict Academy + Course IDOR protection.
     */
    public function downloadMaterial(Request $request, $id)
    {
        $student = $this->getStudent($request);
        $enrolledCourseIds = $student->admissions()->pluck('course_id')->filter()->unique()->values()->toArray();
        $enrolledBatchIds = $student->admissions()->pluck('batch_id')->filter()->unique()->values()->toArray();

        $material = StudyMaterial::findOrFail($id);

        if (!$material->status) {
            abort(404, 'Material is not currently available.');
        }

        // Enforce Academy Isolation
        if ($material->centre_id !== null && (int) $material->centre_id !== (int) $student->centre_id) {
            abort(403, 'Unauthorized: this study material belongs to another academy.');
        }

        // Enforce Course Isolation
        if ($material->course_id && !in_array((int) $material->course_id, array_map('intval', $enrolledCourseIds), true)) {
            abort(403, 'Unauthorized: you are not enrolled in this course.');
        }

        // Enforce Batch Isolation
        if ($material->batch_id && !in_array((int) $material->batch_id, array_map('intval', $enrolledBatchIds), true)) {
            abort(403, 'Unauthorized: this study material is restricted to another batch.');
        }

        $ext = strtolower(pathinfo((string) $material->file_path, PATHINFO_EXTENSION));
        $isPdfOrDrive = $material->material_type === 'pdf'
            || $ext === 'pdf'
            || ($material->external_url && \App\Models\StudyPdf::extractDriveFileId($material->external_url));

        if ($isPdfOrDrive && ($material->file_path || $material->external_url)) {
            $request->merge(['material_id' => $material->id]);
            return app(StudentDashboardController::class)->redirectToStudyPortal($request, 'note');
        }

        if ($material->external_url && empty($material->file_path)) {
            return redirect()->away($material->external_url);
        }

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            return Storage::disk('public')->download($material->file_path, basename($material->file_path));
        }

        abort(404, 'Study material file not found.');
    }

    public function submitAssignment(Request $request, $materialId)
    {
        $student = $this->getStudent($request);
        $enrolledCourseIds = $student->admissions()->pluck('course_id')->filter()->unique()->values()->toArray();
        $enrolledBatchIds = $student->admissions()->pluck('batch_id')->filter()->unique()->values()->toArray();
        $material = StudyMaterial::where('status', true)->findOrFail($materialId);

        if ($material->centre_id !== null && (int) $material->centre_id !== (int) $student->centre_id) {
            abort(403, 'Unauthorized: assignment belongs to another academy.');
        }
        if ($material->course_id && !in_array((int) $material->course_id, array_map('intval', $enrolledCourseIds), true)) {
            abort(403, 'Unauthorized: you are not enrolled in this course.');
        }
        if ($material->batch_id && !in_array((int) $material->batch_id, array_map('intval', $enrolledBatchIds), true)) {
            abort(403, 'Unauthorized: this assignment is restricted to another batch.');
        }

        $validated = $request->validate([
            'submission_text' => 'required_without:file|nullable|string|max:5000',
            'file'            => 'nullable|file|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = \App\Services\FileUploadService::uploadDocument($request->file('file'), 'assignments/student_' . $student->id);
        }

        \App\Models\AssignmentSubmission::updateOrCreate(
            ['study_material_id' => $material->id, 'student_id' => $student->id],
            [
                'centre_id'       => $student->centre_id,
                'submission_text' => $validated['submission_text'] ?? null,
                'file_path'       => $filePath,
                'submitted_at'    => now(),
            ]
        );

        return back()->with('success', 'Assignment submitted successfully.');
    }

    /**
     * Display examination schedule, admit cards, and upcoming exams.
     */
    public function exams(?Request $request = null)
    {
        $request = $request ?? request();
        $student = $this->getStudent($request);
        $admission = $this->getActiveAdmission($student);

        $courseId = $admission?->course_id;

        $examsQuery = Exam::query();
        if ($courseId) {
            $examsQuery->where(function ($q) use ($courseId) {
                $q->where('course_id', $courseId)
                  ->orWhereNull('course_id');
            });
        } else {
            $examsQuery->whereNull('course_id');
        }

        $exams = $examsQuery->with('course')
            ->orderBy('exam_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $admitCards = AdmitCard::where('student_id', $student->id)
            ->pluck('id', 'exam_id')
            ->toArray();

        $results = ExamResult::where('student_id', $student->id)
            ->where('result_status', '!=', 'withheld')
            ->whereHas('exam', function ($eq) {
                $eq->whereIn('status', ['published', 'evaluated']);
            })
            ->pluck('id', 'exam_id')
            ->toArray();

        return view('student.academic.exams', compact('student', 'admission', 'exams', 'admitCards', 'results'));
    }

    /**
     * Display/print admit card for an examination.
     */
    public function admitCard(Request $request, $exam_id)
    {
        $student = $this->getStudent($request);
        $student->load(['centre.state', 'centre.district']);
        $admission = $this->getActiveAdmission($student);

        $exam = Exam::with('course')->findOrFail($exam_id);

        // Security check: must belong to student's course or be universal
        if ($exam->course_id && (!$admission || $exam->course_id !== $admission->course_id)) {
            abort(403, 'You are not enrolled in the course for this examination.');
        }

        $admitCard = AdmitCard::where('student_id', $student->id)
            ->where('exam_id', $exam_id)
            ->with(['centre.state', 'centre.district', 'student.user'])
            ->first();

        return view('student.academic.admit_card', compact('student', 'admission', 'exam', 'admitCard'));
    }

    /**
     * Display exam results list.
     */
    public function results(Request $request)
    {
        $student = $this->getStudent($request);
        $admission = $this->getActiveAdmission($student);

        $results = ExamResult::where('student_id', $student->id)
            ->where('result_status', '!=', 'withheld')
            ->where(function ($q) {
                $q->whereNull('exam_id')
                  ->orWhereHas('exam', function ($eq) {
                      $eq->whereIn('status', ['published', 'evaluated']);
                  });
            })
            ->with(['exam', 'course', 'centre'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('student.academic.results', compact('student', 'admission', 'results'));
    }

    /**
     * Display or print detailed marksheet.
     */
    public function marksheet(Request $request, $id)
    {
        $student = $this->getStudent($request);

        $result = ExamResult::where('id', $id)
            ->where('student_id', $student->id)
            ->with(['exam', 'course', 'centre', 'student.user', 'subjectResults.subject', 'marksheet'])
            ->firstOrFail();

        if ($result->result_status === 'withheld') {
            abort(403, 'Your examination result has been withheld. Please contact your study centre administration.');
        }

        if ($result->exam && !in_array($result->exam->status, ['published', 'evaluated'])) {
            abort(403, 'Examination results are awaiting official publication by the central examination board.');
        }

        return view('student.academic.marksheet', compact('student', 'result'));
    }

    /**
     * Display issued certificates.
     */
    public function certificates(Request $request)
    {
        $student = $this->getStudent($request);
        $admission = $this->getActiveAdmission($student);

        $certificates = Certificate::where('student_id', $student->id)
            ->with(['course', 'centre', 'result'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('student.academic.certificates', compact('student', 'admission', 'certificates'));
    }

    /**
     * Display / print student's official diploma certificate.
     */
    public function printCertificate(Request $request, $id)
    {
        $student = $this->getStudent($request);

        $certificate = Certificate::where('id', $id)
            ->where('student_id', $student->id)
            ->with(['student.centre', 'course', 'centre', 'result'])
            ->firstOrFail();

        if ($certificate->status === 'revoked') {
            abort(403, 'This certificate has been revoked. Please contact the administration.');
        }

        return view('student.academic.certificate_print', compact('student', 'certificate'));
    }
}
