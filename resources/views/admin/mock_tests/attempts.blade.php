@extends('layouts.admin')

@section('title', 'Student Attempts - ' . $mockTest->title)

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-square-poll-vertical text-info me-2"></i>Student Results: {{ $mockTest->title }}
            </h4>
            <div class="text-muted small">
                <span>Passing: <strong>{{ $mockTest->passing_percentage }}%</strong></span>
                <span class="mx-2">•</span>
                <span>Total Marks: <strong>{{ $mockTest->total_marks }}</strong></span>
                <span class="mx-2">•</span>
                <span>Total Attempts: <strong>{{ $attempts->total() }}</strong></span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.mock-tests.questions', $mockTest->id) }}" class="btn btn-outline-primary rounded-2">
                <i class="fa-solid fa-list-check me-1"></i> Questions
            </a>
            <a href="{{ route('admin.mock-tests.index') }}" class="btn btn-outline-secondary rounded-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-users me-2 text-primary"></i>Test Submissions Report
            </h6>
            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('admin.mock-tests.attempts', ['mock_test' => $mockTest->id, 'type' => 'all']) }}"
                   class="btn {{ ($type ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All ({{ ($guestCount ?? 0) + ($registeredCount ?? 0) }})
                </a>
                <a href="{{ route('admin.mock-tests.attempts', ['mock_test' => $mockTest->id, 'type' => 'registered']) }}"
                   class="btn {{ ($type ?? 'all') === 'registered' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Registered Students ({{ $registeredCount ?? 0 }})
                </a>
                <a href="{{ route('admin.mock-tests.attempts', ['mock_test' => $mockTest->id, 'type' => 'guest']) }}"
                   class="btn {{ ($type ?? 'all') === 'guest' ? 'btn-success' : 'btn-outline-secondary' }}">
                    Guest Attempts ({{ $guestCount ?? 0 }})
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3">Student Name</th>
                        <th>Roll No</th>
                        <th>Centre</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Result Status</th>
                        <th>Attempt Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $att)
                    <tr>
                        <td class="ps-3">
                            @if($att->student_id)
                                <strong class="text-dark">{{ $att->student?->full_name ?? 'Student #' . $att->student_id }}</strong>
                                <span class="badge bg-primary-subtle text-primary ms-1" style="font-size:10px;">Registered</span>
                            @else
                                <strong class="text-dark">{{ $att->customer_name ?: 'Guest Learner' }}</strong>
                                <span class="badge bg-success-subtle text-success ms-1" style="font-size:10px;">Guest</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-monospace text-primary fw-bold">{{ $att->student?->roll_no ?? ($att->customer_mobile ?? 'GUEST') }}</span>
                        </td>
                        <td>
                            <span class="small text-muted">{{ $att->student?->centre?->centre_name ?? '—' }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">{{ $att->score }}</span> / {{ $mockTest->total_marks }}
                            <div class="small text-muted">{{ $att->correct_answers }} Correct • {{ $att->wrong_answers }} Wrong</div>
                        </td>
                        <td>
                            <span class="fw-bold">{{ number_format($att->percentage, 1) }}%</span>
                        </td>
                        <td>
                            @if($att->is_passed)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fa-solid fa-check-circle me-1"></i>Passed
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    <i class="fa-solid fa-circle-xmark me-1"></i>Failed
                                </span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $att->completed_at ? $att->completed_at->format('d M Y, h:i A') : '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-user-clock fa-3x text-secondary opacity-50 mb-3 d-block"></i>
                            <div>No student has attempted this mock test yet.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attempts->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $attempts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
