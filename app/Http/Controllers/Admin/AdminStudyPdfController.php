<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\StudyPdf;
use Illuminate\Http\Request;

class AdminStudyPdfController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyPdf::with(['course', 'creator', 'approver'])->latest();

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('subject_name', 'like', "%{$q}%")
                    ->orWhere('chapter_name', 'like', "%{$q}%");
            });
        }

        $pdfs = $query->paginate(20)->withQueryString();
        $courses = Course::where('status', true)->orderBy('course_name')->get();
        $purchases = \App\Models\StudyPdfPurchase::with(['studyPdf', 'student'])
            ->where('status', 'completed')
            ->latest('paid_at')
            ->take(15)
            ->get();

        $stats = [
            'total'     => StudyPdf::count(),
            'active'    => StudyPdf::where('is_active', true)->where('approval_status', 'approved')->count(),
            'pending'   => StudyPdf::where('approval_status', 'pending')->count(),
            'hidden'    => StudyPdf::where('is_active', false)->count(),
            'purchases' => \App\Models\StudyPdfPurchase::where('status', 'completed')->count(),
            'revenue'   => (float) \App\Models\StudyPdfPurchase::where('status', 'completed')->sum('amount_paid'),
        ];

        return view('admin.study_pdfs.index', compact('pdfs', 'courses', 'stats', 'purchases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:191',
            'course_id'        => 'nullable|exists:courses,id',
            'subject_name'     => 'nullable|string|max:150',
            'chapter_name'     => 'nullable|string|max:150',
            'price'            => 'nullable|numeric|min:0|max:100000',
            'is_guest_allowed' => 'nullable|boolean',
            'drive_url'        => 'nullable|string|max:1000',
            'pdf_file'         => 'nullable|file|mimes:pdf|max:20480',
            'description'      => 'nullable|string|max:1000',
            'is_active'        => 'nullable|boolean',
        ]);

        $driveUrl = trim((string) ($validated['drive_url'] ?? ''));
        $fileId = $driveUrl !== '' ? StudyPdf::extractDriveFileId($driveUrl) : null;
        if ($driveUrl !== '' && !$fileId) {
            return back()->withInput()->with('error', 'Invalid Google Drive PDF link. Please paste a valid Google Drive share/view link or upload a PDF file.');
        }

        $uploadedPath = null;
        if ($request->hasFile('pdf_file')) {
            $uploadedPath = $request->file('pdf_file')->store('study_pdfs', 'local');
        }

        if (!$fileId && !$uploadedPath) {
            return back()->withInput()->with('error', 'Please provide either a Google Drive PDF link or upload a PDF file.');
        }

        $price = (float) ($validated['price'] ?? 0);
        $guestAllowed = $price > 0 ? false : $request->boolean('is_guest_allowed', false);

        $pdf = StudyPdf::create([
            'title'            => $validated['title'],
            'course_id'        => $validated['course_id'] ?? null,
            'subject_name'     => $validated['subject_name'] ?? null,
            'chapter_name'     => $validated['chapter_name'] ?? null,
            'price'            => $price,
            'is_guest_allowed' => $guestAllowed,
            'drive_url'        => $driveUrl !== '' ? $driveUrl : null,
            'drive_file_id'    => $fileId,
            'file_path'        => $uploadedPath,
            'description'      => $validated['description'] ?? null,
            'is_active'        => $request->boolean('is_active', true),
            'approval_status'  => 'approved',
            'created_by'       => auth()->id(),
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
        ]);

        AuditLog::record('study_pdf_created', $pdf, null, ['title' => $pdf->title]);

        return back()->with('success', "Study PDF '{$pdf->title}' added successfully for in-portal viewing.");
    }

    public function update(Request $request, StudyPdf $studyPdf)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:191',
            'course_id'        => 'nullable|exists:courses,id',
            'subject_name'     => 'nullable|string|max:150',
            'chapter_name'     => 'nullable|string|max:150',
            'price'            => 'nullable|numeric|min:0|max:100000',
            'is_guest_allowed' => 'nullable|boolean',
            'drive_url'        => 'nullable|string|max:1000',
            'pdf_file'         => 'nullable|file|mimes:pdf|max:20480',
            'remove_file'      => 'nullable|boolean',
            'description'      => 'nullable|string|max:1000',
            'is_active'        => 'nullable|boolean',
        ]);

        $driveUrl = trim((string) ($validated['drive_url'] ?? ''));
        $fileId = $driveUrl !== '' ? StudyPdf::extractDriveFileId($driveUrl) : null;
        if ($driveUrl !== '' && !$fileId) {
            return back()->withInput()->with('error', 'Invalid Google Drive PDF link.');
        }

        $oldFilePath = $studyPdf->file_path;
        $oldFileDisk = $studyPdf->uploadedFileDisk();
        $uploadedPath = $studyPdf->file_path;
        $shouldDeleteOld = false;

        if ($request->hasFile('pdf_file')) {
            $uploadedPath = $request->file('pdf_file')->store('study_pdfs', 'local');
            $shouldDeleteOld = !empty($oldFilePath) && $oldFilePath !== $uploadedPath;
        } elseif ($request->boolean('remove_file')) {
            $uploadedPath = null;
            $shouldDeleteOld = !empty($oldFilePath);
        }

        if (!$fileId && !$uploadedPath) {
            return back()->withInput()->with('error', 'Please provide either a Google Drive PDF link or upload a PDF file.');
        }

        if ($shouldDeleteOld && $oldFileDisk) {
            \Illuminate\Support\Facades\Storage::disk($oldFileDisk)->delete($oldFilePath);
        }

        $price = (float) ($validated['price'] ?? 0);
        $guestAllowed = $price > 0 ? false : $request->boolean('is_guest_allowed', false);

        $studyPdf->update([
            'title'            => $validated['title'],
            'course_id'        => $validated['course_id'] ?? null,
            'subject_name'     => $validated['subject_name'] ?? null,
            'chapter_name'     => $validated['chapter_name'] ?? null,
            'price'            => $price,
            'is_guest_allowed' => $guestAllowed,
            'drive_url'        => $driveUrl !== '' ? $driveUrl : null,
            'drive_file_id'    => $fileId,
            'file_path'        => $uploadedPath,
            'description'      => $validated['description'] ?? null,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        AuditLog::record('study_pdf_updated', $studyPdf, null, ['title' => $studyPdf->title]);

        return back()->with('success', "Study PDF '{$studyPdf->title}' updated.");
    }

    public function toggleGuest(StudyPdf $studyPdf)
    {
        if ($studyPdf->isPaid()) {
            return back()->with('error', 'Paid PDFs cannot be opened for Guests. Set price to ₹0 first.');
        }
        $studyPdf->update(['is_guest_allowed' => !$studyPdf->is_guest_allowed]);
        $state = $studyPdf->is_guest_allowed ? 'Allowed for Guests' : 'Registered Students Only';
        return back()->with('success', "Study PDF '{$studyPdf->title}' is now {$state}.");
    }

    public function toggleStatus(StudyPdf $studyPdf)
    {
        $studyPdf->update(['is_active' => !$studyPdf->is_active]);
        $state = $studyPdf->is_active ? 'shown (ON)' : 'hidden (OFF)';
        return back()->with('success', "Study PDF '{$studyPdf->title}' is now {$state}.");
    }

    public function approve(StudyPdf $studyPdf)
    {
        $studyPdf->update([
            'approval_status' => 'approved',
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
            'is_active'       => true,
        ]);
        AuditLog::record('study_pdf_approved', $studyPdf, null, ['title' => $studyPdf->title]);
        return back()->with('success', "Study PDF '{$studyPdf->title}' approved and now visible to students.");
    }

    public function reject(StudyPdf $studyPdf)
    {
        $studyPdf->update([
            'approval_status' => 'rejected',
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
            'is_active'       => false,
        ]);
        AuditLog::record('study_pdf_rejected', $studyPdf, null, ['title' => $studyPdf->title]);
        return back()->with('success', "Study PDF '{$studyPdf->title}' rejected.");
    }

    public function preview(StudyPdf $studyPdf)
    {
        $previewUrl = $studyPdf->preview_url;
        $isUploadedPdf = false;
        if (!$previewUrl && $studyPdf->hasUploadedFile()) {
            $previewUrl = route('admin.study-pdfs.stream', $studyPdf);
            $isUploadedPdf = true;
        }

        if (!$previewUrl) {
            return redirect()->route('admin.study-pdfs.index')
                ->with('error', 'No valid Google Drive link or uploaded PDF file found for preview.');
        }

        return view('pages.pdf_library.viewer', [
            'pdf'           => $studyPdf->load('course'),
            'student'       => null,
            'previewUrl'    => $previewUrl,
            'isUploadedPdf' => $isUploadedPdf,
            'backUrl'       => route('admin.study-pdfs.index'),
            'viewerLabel'   => 'Admin Preview',
        ]);
    }

    public function stream(StudyPdf $studyPdf)
    {
        $disk = $studyPdf->uploadedFileDisk();
        if (!$disk) {
            abort(404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk($disk)->path($studyPdf->file_path);

        return response()->file($fullPath, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="' . \Illuminate\Support\Str::slug($studyPdf->title) . '.pdf"',
            'Cache-Control'          => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'                 => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(StudyPdf $studyPdf)
    {
        $title = $studyPdf->title;
        $disk = $studyPdf->uploadedFileDisk();
        $path = $studyPdf->file_path;
        $studyPdf->delete();
        if ($disk && $path) {
            \Illuminate\Support\Facades\Storage::disk($disk)->delete($path);
        }
        AuditLog::record('study_pdf_deleted', null, ['title' => $title], null);
        return back()->with('success', "Study PDF '{$title}' deleted.");
    }
}
