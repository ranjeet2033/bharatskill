@extends('layouts.admin')

@section('title', 'Branch Students - Franchise Owner Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FRANCHISE OWNER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Branch Students</h1>
        <p class="text-muted small mb-0">{{ $centre->centre_name ?? 'Branch' }} ({{ $centre->centre_code ?? '-' }})</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(isset($centres) && $centres->count() > 1)
        <form method="GET" action="{{ route('franchise-owner.students') }}">
            <select name="centre_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($centres as $c)
                    <option value="{{ $c->id }}" {{ ($centre && $centre->id === $c->id) ? 'selected' : '' }}>{{ $c->centre_code }} — {{ $c->centre_name }}</option>
                @endforeach
            </select>
        </form>
        @endif
        <a href="{{ route('franchise-owner.dashboard', ['centre_id' => $centre?->id]) }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Owner Dashboard</a>
    </div>
</div>

<div class="bsn-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Mobile</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $stu)
                <tr>
                    <td class="font-monospace fw-bold">{{ $stu->roll_no }}</td>
                    <td class="fw-semibold">{{ $stu->full_name }}</td>
                    <td>{{ $stu->admissions->first()?->course?->course_name ?? 'Course' }}</td>
                    <td>{{ $stu->mobile }}</td>
                    <td><span class="badge bg-success-subtle text-success">{{ ucfirst($stu->status ?? 'enrolled') }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No students enrolled in this branch yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students instanceof \Illuminate\Pagination\AbstractPaginator && $students->hasPages())
        <div class="p-3">{{ $students->links() }}</div>
    @endif
</div>
@endsection
