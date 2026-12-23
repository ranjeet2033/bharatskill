@extends('layouts.admin')

@section('title', 'Faculty / Teacher Panel - BHARAT SKILLNOVA')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FACULTY &amp; TEACHER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-muted small mb-0">Academy: <strong>{{ $centre->centre_name ?? 'Assigned Academy' }}</strong> &bull; Academy + Course Scoped Content</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('centre.attendance.index') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-calendar-check me-1"></i> Mark Attendance</a>
        <a href="{{ route('centre.exams.marks.index') }}" class="btn btn-success btn-sm" style="background:#0F9D58;border-color:#0F9D58;">Enter Marks</a>
    </div>
</div>

<section class="bsn-stat-grid">
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon blue"><i class="fa-solid fa-layer-group"></i></span>
        <strong>{{ $batches->count() }}</strong>
        <span class="small fw-semibold">Assigned Batches</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon green"><i class="fa-solid fa-user-graduate"></i></span>
        <strong>{{ number_format($studentCount) }}</strong>
        <span class="small fw-semibold">Academy Students</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon orange"><i class="fa-solid fa-file-pdf"></i></span>
        <strong>{{ $materials->count() }}</strong>
        <span class="small fw-semibold">Uploaded Materials</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon violet"><i class="fa-solid fa-pen-nib"></i></span>
        <strong>{{ $exams->count() }}</strong>
        <span class="small fw-semibold">Active Exams</span>
    </div>
</section>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="bsn-card p-3">
            <h2 class="h6 fw-bold mb-3"><i class="fa-solid fa-cloud-arrow-up text-primary me-2"></i>Upload Academy Study Material / Assignment</h2>
            <form method="POST" action="{{ route('faculty.materials.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Course <span class="text-danger">*</span></label>
                        <select name="course_id" class="form-select form-select-sm" required>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->course_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Batch (Optional)</label>
                        <select name="batch_id" class="form-select form-select-sm">
                            <option value="">All Batches</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id }}">{{ $b->batch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="material_type" class="form-select form-select-sm" required>
                            <option value="notes">Notes / PDF</option>
                            <option value="pdf">E-Book PDF</option>
                            <option value="video">Video Lesson</option>
                            <option value="link">Class Link</option>
                            <option value="assignment">Assignment</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Assignment Due Date</label>
                        <input type="date" name="due_date" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">File (PDF/Doc/Zip)</label>
                    <input type="file" name="file" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Video / Class Link URL</label>
                    <input type="url" name="class_link" class="form-control form-control-sm" placeholder="https://...">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="status" value="1" class="form-check-input" id="matPublish" checked>
                    <label class="form-check-label small" for="matPublish">Publish immediately to enrolled students</label>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">Upload to Academy Library</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Academy-Isolated Study Materials &amp; Assignments</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Title</th><th>Course</th><th>Type</th></tr></thead>
                    <tbody>
                        @forelse($materials as $m)
                            <tr>
                                <td class="fw-semibold">{{ $m->title }}</td>
                                <td>{{ $m->course->course_name ?? 'Course' }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ strtoupper($m->material_type ?? 'PDF') }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No materials uploaded by your academy yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(isset($submissions) && $submissions->isNotEmpty())
<div class="bsn-card mt-3">
    <div class="p-3 border-bottom fw-bold">Student Assignment Submissions &amp; Grading</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Student</th><th>Assignment</th><th>Submission</th><th>Grade / Feedback</th></tr></thead>
            <tbody>
                @foreach($submissions as $sub)
                    <tr>
                        <td class="fw-semibold">{{ $sub->student->full_name ?? 'Student' }}</td>
                        <td>{{ $sub->material->title ?? 'Assignment' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($sub->submission_text ?? 'File uploaded', 50) }}</td>
                        <td>
                            <form method="POST" action="{{ route('faculty.assignments.grade', $sub) }}" class="d-flex gap-1">
                                @csrf
                                <input type="number" step="0.5" name="marks" value="{{ $sub->marks }}" class="form-control form-control-sm" style="width:80px;" placeholder="Marks" required>
                                <input type="text" name="feedback" value="{{ $sub->feedback }}" class="form-control form-control-sm" placeholder="Feedback">
                                <button class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
