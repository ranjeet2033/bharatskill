@extends('layouts.admin')

@section('title', 'Assigned Batches - Faculty Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FACULTY &amp; TEACHER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Assigned Batches</h1>
        <p class="text-muted small mb-0">Academy: <strong>{{ $centre->centre_name ?? 'Assigned Academy' }}</strong> &bull; Only batches assigned to you</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('faculty.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Dashboard</a>
        <a href="{{ route('faculty.attendance') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-calendar-check me-1"></i> Mark Attendance</a>
    </div>
</div>

<div class="bsn-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Batch Name</th>
                    <th>Course</th>
                    <th>Timing</th>
                    <th>Active Students</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $b)
                <tr>
                    <td class="fw-bold">{{ $b->batch_name }}</td>
                    <td>{{ $b->course?->course_name ?? 'Course' }}</td>
                    <td>{{ $b->start_time ? \Carbon\Carbon::parse($b->start_time)->format('h:i A') : '-' }} - {{ $b->end_time ? \Carbon\Carbon::parse($b->end_time)->format('h:i A') : '-' }}</td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $b->admissions->where('status', 'active')->count() }}</span></td>
                    <td><span class="badge {{ $b->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($b->status ?? 'active') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('faculty.attendance', ['batch_id' => $b->id]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-calendar-check me-1"></i> Attendance
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No batches assigned to your faculty account yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
