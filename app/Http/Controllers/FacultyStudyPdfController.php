<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudyPdf;
use Illuminate\Http\Request;

class FacultyStudyPdfController extends Controller
{
    public function index()
    {
        $pdfs = StudyPdf::with('course')
            ->where('created_by', auth()->id())
            ->latest()
            ->paginate(20);

        $courses = Course::where('status', true)->orderBy('course_name')->get();

        return view('panels.faculty.study_pdfs', compact('pdfs', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'course_id'    => 'nullable|exists:courses,id',
            'subject_name' => 'required|string|max:150',
            'chapter_name' => 'nullable|string|max:150',
            'drive_url'    => 'nullable|string|max:1000',
            'pdf_file'     => 'nullable|file|mimes:pdf|max:20480',
            'description'  => 'nullable|string|max:1000',
        ]);

        $driveUrl = trim((string) ($validated['drive_url'] ?? ''));
        $fileId = $driveUrl !== '' ? StudyPdf::extractDriveFileId($driveUrl) : null;
        if ($driveUrl !== '' && !$fileId) {
            return back()->withInput()->with('error', 'Please paste a valid Google Drive PDF link.');
        }

        $uploadedPath = null;
        if ($request->hasFile('pdf_file')) {
            $uploadedPath = $request->file('pdf_file')->store('study_pdfs', 'local');
        }

        if (!$fileId && !$uploadedPath) {
            return back()->withInput()->with('error', 'Please provide a Google Drive PDF link or upload a PDF file.');
        }

        StudyPdf::create([
            'title'            => $validated['title'],
            'course_id'        => $validated['course_id'] ?? null,
            'subject_name'     => $validated['subject_name'],
            'chapter_name'     => $validated['chapter_name'] ?? null,
            'drive_url'        => $driveUrl !== '' ? $driveUrl : null,
            'drive_file_id'    => $fileId,
            'file_path'        => $uploadedPath,
            'description'      => $validated['description'] ?? null,
            'is_active'        => true,
            'is_guest_allowed' => false,
            'approval_status'  => 'pending',
            'created_by'       => auth()->id(),
        ]);

        return back()->with('success', 'Study PDF submitted! It will appear in the Study Portal after Super Admin approval.');
    }
}
