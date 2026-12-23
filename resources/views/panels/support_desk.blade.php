@extends('layouts.admin')

@section('title', 'Support & Verification Panel - BHARAT SKILLNOVA')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> SUPPORT &amp; VERIFICATION PANEL</div>
        <h1 class="h3 fw-bold mb-1">Helpdesk, Queries &amp; Verification</h1>
        <p class="text-muted small mb-0">Support tickets, academy queries, DPDP grievances, and certificate verification logs.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.support.index') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-ticket me-1"></i> Assigned Tickets</a>
        <a href="{{ route('verify.certificate') }}" target="_blank" class="btn btn-outline-primary btn-sm">Public Verifier</a>
    </div>
</div>

<section class="bsn-stat-grid">
    <a class="bsn-card bsn-stat-card" href="{{ route('admin.support.index') }}">
        <span class="bsn-tile-icon orange"><i class="fa-solid fa-ticket"></i></span>
        <strong>{{ number_format($openTickets) }}</strong>
        <span class="small fw-semibold">Open Tickets</span>
    </a>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon green"><i class="fa-solid fa-circle-check"></i></span>
        <strong>{{ number_format($resolvedTickets) }}</strong>
        <span class="small fw-semibold">Resolved Tickets</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon blue"><i class="fa-solid fa-envelope-open-text"></i></span>
        <strong>{{ number_format($newQueries) }}</strong>
        <span class="small fw-semibold">New Queries</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon violet"><i class="fa-solid fa-shield-halved"></i></span>
        <strong>{{ number_format($verificationsCount) }}</strong>
        <span class="small fw-semibold">Verification Checks</span>
    </div>
</section>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Recent Support Tickets</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Subject</th><th>User</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($tickets as $t)
                            <tr>
                                <td><a href="{{ route('admin.support.show', $t) }}" class="fw-semibold text-decoration-none">{{ $t->subject }}</a></td>
                                <td>{{ $t->user->name ?? 'User' }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ strtoupper($t->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No tickets found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Certificate &amp; ID Verification Logs</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Query</th><th>Result</th><th>Time</th></tr></thead>
                    <tbody>
                        @forelse($recentVerifications as $v)
                            <tr>
                                <td class="font-monospace">{{ $v->query ?? $v->certificate_no ?? 'Lookup' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ strtoupper($v->result ?? 'LOGGED') }}</span></td>
                                <td class="text-muted">{{ $v->created_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No verification logs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
