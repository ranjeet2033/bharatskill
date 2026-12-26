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
            'drive_url'    => 'required|string|max:1000',
            'description'  => 'nullable|string|max:1000',
        ]);

        $fileId = StudyPdf::extractDriveFileId($validated['drive_url']);
        if (!$fileId) {
            return back()->withInput()->with('error', 'Please paste a valid Google Drive PDF link.');
        }

        StudyPdf::create([
            'title'           => $validated['title'],
            'course_id'       => $validated['course_id'] ?? null,
            'subject_name'    => $validated['subject_name'],
            'chapter_name'    => $validated['chapter_name'] ?? null,
            'drive_url'       => trim($validated['drive_url']),
            'drive_file_id'   => $fileId,
            'description'     => $validated['description'] ?? null,
            'is_active'       => true,
            'approval_status' => 'pending',
            'created_by'      => auth()->id(),
        ]);

        return back()->with('success', 'Study PDF submitted! It will appear in the Study Portal after Super Admin approval.');
    }
}
