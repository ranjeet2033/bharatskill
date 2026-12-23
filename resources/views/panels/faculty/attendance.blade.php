@extends('layouts.admin')

@section('title', 'Mark Attendance - Faculty Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FACULTY &amp; TEACHER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Mark &amp; Review Attendance</h1>
        <p class="text-muted small mb-0">Academy: <strong>{{ $centre->centre_name ?? 'Assigned Academy' }}</strong></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('faculty.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Dashboard</a>
        <a href="{{ route('faculty.batches') }}" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-layer-group me-1"></i> Assigned Batches</a>
    </div>
</div>

<div class="bsn-card p-3 mb-4">
    <form method="GET" action="{{ route('faculty.attendance') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Select Assigned Batch</label>
            <select name="batch_id" class="form-select form-select-sm">
                @forelse($batches as $b)
                    <option value="{{ $b->id }}" {{ ($selectedBatch?->id === $b->id) ? 'selected' : '' }}>
                        {{ $b->batch_name }} ({{ $b->course?->course_name ?? 'Course' }})
                    </option>
                @empty
                    <option value="">No batches assigned</option>
                @endforelse
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Attendance Date</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fa-solid fa-filter me-1"></i> Load Students</button>
        </div>
    </form>
</div>

@if($selectedBatch)
<div class="bsn-card p-3">
    <h2 class="h6 fw-bold mb-3">{{ $selectedBatch->batch_name }} &mdash; {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</h2>
    @if($students->isEmpty())
        <p class="text-muted small mb-0 py-3 text-center">No active students enrolled in this batch yet.</p>
    @else
    <form method="POST" action="{{ route('faculty.attendance.mark', $selectedBatch->id) }}">
        @csrf
        <input type="hidden" name="attendance_date" value="{{ $date }}">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-3 small">
                <thead class="table-light">
                    <tr>
                        <th>Roll No</th>
                        <th>Student Name</th>
                        <th>Mobile</th>
                        <th>Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $stu)
                    @php $cur = $existingAttendance->get($stu->id, 'present'); @endphp
                    <tr>
                        <td class="font-monospace fw-semibold">{{ $stu->roll_no }}</td>
                        <td class="fw-semibold">{{ $stu->full_name }}</td>
                        <td>{{ $stu->mobile }}</td>
                        <td>
                            <select name="statuses[{{ $stu->id }}]" class="form-select form-select-sm" style="max-width: 180px;">
                                <option value="present" {{ $cur === 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ $cur === 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ $cur === 'late' ? 'selected' : '' }}>Late</option>
                                <option value="half_day" {{ $cur === 'half_day' ? 'selected' : '' }}>Half Day</option>
                            </select>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i> Save Attendance</button>
    </form>
    @endif
</div>
@else
<div class="bsn-card p-4 text-center text-muted small">
    No assigned batch found. Ask your Academy Admin to assign a batch to your faculty account.
</div>
@endif
@endsection
