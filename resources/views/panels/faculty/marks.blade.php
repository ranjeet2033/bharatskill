@extends('layouts.admin')

@section('title', 'Marks Entry - Faculty Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FACULTY &amp; TEACHER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Marks Entry</h1>
        <p class="text-muted small mb-0">Academy: <strong>{{ $centre->centre_name ?? 'Assigned Academy' }}</strong></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('faculty.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Dashboard</a>
        <a href="{{ route('faculty.batches') }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-layer-group me-1"></i> Assigned Batches</a>
    </div>
</div>

<div class="bsn-card p-3 mb-4">
    <form method="GET" action="{{ route('faculty.marks') }}" class="row g-3 align-items-end">
        <div class="col-md-9">
            <label class="form-label small fw-semibold">Select Exam</label>
            <select name="exam_id" class="form-select form-select-sm">
                @forelse($exams as $ex)
                    <option value="{{ $ex->id }}" {{ ($selectedExam?->id === $ex->id) ? 'selected' : '' }}>
                        {{ $ex->exam_title }} ({{ $ex->course?->course_name ?? 'Course' }} &bull; Max: {{ $ex->total_marks ?? 100 }})
                    </option>
                @empty
                    <option value="">No exams available</option>
                @endforelse
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fa-solid fa-filter me-1"></i> Load Students</button>
        </div>
    </form>
</div>

@if($selectedExam)
<div class="bsn-card p-3">
    <h2 class="h6 fw-bold mb-3">{{ $selectedExam->exam_title }} (Max Marks: {{ $selectedExam->total_marks ?? 100 }})</h2>
    @if($students->isEmpty())
        <p class="text-muted small mb-0 py-3 text-center">No eligible students found in your assigned batches for this exam's course.</p>
    @else
    <form method="POST" action="{{ route('faculty.marks.store', $selectedExam->id) }}">
        @csrf
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-3 small">
                <thead class="table-light">
                    <tr>
                        <th>Roll No</th>
                        <th>Student Name</th>
                        <th>Marks Obtained</th>
                        <th>Current Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $stu)
                    @php $res = $existingResults->get($stu->id); @endphp
                    <tr>
                        <td class="font-monospace fw-semibold">{{ $stu->roll_no }}</td>
                        <td class="fw-semibold">{{ $stu->full_name }}</td>
                        <td>
                            <input type="number" step="0.5" min="0" max="{{ $selectedExam->total_marks ?? 100 }}" name="marks[{{ $stu->id }}]" class="form-control form-control-sm" style="max-width: 140px;" value="{{ $res?->total_marks_obtained }}">
                        </td>
                        <td>
                            @if($res)
                                <span class="badge {{ $res->result_status === 'passed' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($res->result_status) }} ({{ $res->grade }})</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-save me-1"></i> Save Marks</button>
    </form>
    @endif
</div>
@else
<div class="bsn-card p-4 text-center text-muted small">
    No exams scheduled for your assigned courses yet.
</div>
@endif
@endsection
