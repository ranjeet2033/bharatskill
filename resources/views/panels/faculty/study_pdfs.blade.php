@extends('layouts.admin')

@section('title', 'Submit Study PDF - Faculty Panel')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h2 class="h3 fw-bold text-dark mb-1">
            <i class="fa-solid fa-file-pdf text-danger me-2"></i>Submit Study Notes PDF
        </h2>
        <p class="text-muted small mb-0">Add your subject PDF using a Google Drive link. PDFs become visible to students after Super Admin approval.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3"><i class="fa-solid fa-circle-check me-1"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-3"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 fw-bold">Add Subject PDF</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('faculty.study-pdfs.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold">PDF Title *</label>
                            <input type="text" name="title" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Course</label>
                            <select name="course_id" class="form-select form-select-sm">
                                <option value="">All Courses</option>
                                @foreach($courses as $c)
                                    <option value="{{ $c->id }}">{{ $c->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Subject *</label>
                            <input type="text" name="subject_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Chapter</label>
                            <input type="text" name="chapter_name" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Google Drive PDF Link (Option 1)</label>
                            <input type="text" name="drive_url" class="form-control form-control-sm" placeholder="https://drive.google.com/file/d/.../view">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Or Upload PDF File (Option 2)</label>
                            <input type="file" name="pdf_file" class="form-control form-control-sm" accept="application/pdf">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Submit for Approval</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 fw-bold">My Submitted PDFs</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Title</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pdfs as $pdf)
                                <tr>
                                    <td class="ps-3 fw-bold">{{ $pdf->title }}</td>
                                    <td>{{ $pdf->subject_name }}</td>
                                    <td>
                                        @if($pdf->approval_status === 'approved')
                                            <span class="badge bg-success-subtle text-success">Approved</span>
                                        @elseif($pdf->approval_status === 'pending')
                                            <span class="badge bg-warning-subtle text-dark">Pending Approval</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No submissions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
