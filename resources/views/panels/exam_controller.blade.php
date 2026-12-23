@extends('layouts.admin')

@section('title', 'Examination Controller Panel - BHARAT SKILLNOVA')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> EXAMINATION CONTROLLER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Examination &amp; Evaluation Control</h1>
        <p class="text-muted small mb-0">Scheduling, question bank, evaluation, result publishing, and rechecking requests.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.exams.results') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-square-poll-vertical me-1"></i> Review Results</a>
        <a href="{{ route('admin.exams.create') }}" class="btn btn-outline-primary btn-sm">Schedule Exam</a>
        <a href="{{ route('admin.exams.questions') }}" class="btn btn-outline-primary btn-sm">Question Bank</a>
    </div>
</div>

<section class="bsn-stat-grid">
    <a class="bsn-card bsn-stat-card" href="{{ route('admin.exams.index') }}">
        <span class="bsn-tile-icon blue"><i class="fa-solid fa-calendar-days"></i></span>
        <strong>{{ number_format($totalExams) }}</strong>
        <span class="small fw-semibold">Scheduled Exams</span>
    </a>
    <a class="bsn-card bsn-stat-card" href="{{ route('admin.exams.questions') }}">
        <span class="bsn-tile-icon orange"><i class="fa-solid fa-circle-question"></i></span>
        <strong>{{ number_format($questionCount) }}</strong>
        <span class="small fw-semibold">Question Bank</span>
    </a>
    <a class="bsn-card bsn-stat-card" href="{{ route('admin.exams.results') }}">
        <span class="bsn-tile-icon green"><i class="fa-solid fa-square-poll-vertical"></i></span>
        <strong>{{ number_format($publishedResults) }}</strong>
        <span class="small fw-semibold">Published Results</span>
    </a>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon rose"><i class="fa-solid fa-rotate"></i></span>
        <strong>{{ $recheckRequests->count() }}</strong>
        <span class="small fw-semibold">Rechecking Requests</span>
    </div>
</section>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Exam Cycles &amp; Result Publication</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Exam</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($recentExams as $ex)
                            <tr>
                                <td class="fw-semibold">{{ $ex->exam_title }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ strtoupper($ex->status) }}</span></td>
                                <td>
                                    @if($ex->status !== 'published')
                                        <form method="POST" action="{{ route('exam-controller.exams.publish', $ex) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success">Publish Results</button>
                                        </form>
                                    @else
                                        <span class="badge bg-success-subtle text-success">Published</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No exams scheduled yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Rechecking Requests</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Student</th><th>Exam</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($recheckRequests as $res)
                    <tr>
                        <td class="fw-semibold">{{ $res->student->full_name ?? 'Student' }}</td>
                        <td>{{ $res->exam->title ?? 'Exam' }}</td>
                        <td><span class="badge bg-warning-subtle text-warning">{{ strtoupper($res->recheck_status) }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('exam-controller.recheck.resolve', $res) }}" class="d-flex gap-1">
                                @csrf
                                <select name="recheck_status" class="form-select form-select-sm" style="width:auto;">
                                    <option value="reviewed">Reviewed</option>
                                    <option value="updated">Updated</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <input type="text" name="recheck_remarks" class="form-control form-control-sm" placeholder="Remarks" required>
                                <button class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No pending rechecking requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
@endsection
