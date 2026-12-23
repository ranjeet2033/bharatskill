@extends('layouts.admin')

@section('title', 'Franchise Owner Dashboard - BHARAT SKILLNOVA')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FRANCHISE OWNER PANEL</div>
        <h1 class="h3 fw-bold mb-1">{{ $centre->centre_name ?? 'Franchise Owner Dashboard' }}</h1>
        <p class="text-muted small mb-0">
            Centre Code: <strong class="font-monospace">{{ $centre->centre_code ?? 'PENDING' }}</strong> &bull;
            Affiliation Status: <span class="badge bg-success-subtle text-success">{{ strtoupper($centre->status ?? 'N/A') }}</span>
            @if($renewalDaysLeft !== null && $renewalDaysLeft <= 30)
                <span class="badge bg-warning text-dark ms-2">Renewal Due in {{ max(0, $renewalDaysLeft) }} days</span>
            @endif
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(isset($centres) && $centres->count() > 1)
            <form method="GET" action="{{ route('franchise-owner.dashboard') }}" class="d-flex align-items-center gap-1">
                <select name="centre_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($centres as $c)
                        <option value="{{ $c->id }}" {{ ($centre && $centre->id === $c->id) ? 'selected' : '' }}>
                            {{ $c->centre_code }} — {{ $c->centre_name }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
        <a href="{{ route('franchise-owner.branches') }}" class="btn btn-primary btn-sm">Assigned Branches &rarr;</a>
        <a href="{{ route('franchise-owner.wallet', ['centre_id' => $centre?->id]) }}" class="btn btn-outline-primary btn-sm">Franchise Coins</a>
    </div>
</div>

<section class="bsn-stat-grid">
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon blue"><i class="fa-solid fa-user-graduate"></i></span>
        <strong>{{ number_format($studentCount) }}</strong>
        <span class="small fw-semibold">Branch Students</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon green"><i class="fa-solid fa-id-card"></i></span>
        <strong>{{ number_format($admissionCount) }}</strong>
        <span class="small fw-semibold">Total Admissions</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon teal"><i class="fa-solid fa-indian-rupee-sign"></i></span>
        <strong>₹{{ number_format($feeCollected, 0) }}</strong>
        <span class="small fw-semibold">Fee Collections</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon orange"><i class="fa-solid fa-coins"></i></span>
        <strong>{{ number_format($walletCredits, 0) }} Coins</strong>
        <span class="small fw-semibold">Franchise Coin Credits</span>
    </div>
    <div class="bsn-card bsn-stat-card">
        <span class="bsn-tile-icon violet"><i class="fa-solid fa-users"></i></span>
        <strong>{{ number_format($staffCount) }}</strong>
        <span class="small fw-semibold">Branch Staff</span>
    </div>
</section>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Recent Branch Admissions</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Fee</th></tr></thead>
                    <tbody>
                        @forelse($recentAdmissions as $adm)
                            <tr>
                                <td class="fw-semibold">{{ $adm->student->full_name ?? 'Student' }}</td>
                                <td>{{ $adm->course->course_name ?? 'Course' }}</td>
                                <td class="text-success fw-bold">₹{{ number_format((float)$adm->net_fee, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No admissions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="bsn-card">
            <div class="p-3 border-bottom fw-bold">Branch Staff &amp; Faculty</div>
            <div class="p-3 d-grid gap-2">
                @forelse($staffList as $member)
                    <div class="d-flex justify-content-between align-items-center p-2 border rounded-3">
                        <div>
                            <div class="small fw-bold">{{ $member->name }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $member->email }}</div>
                        </div>
                        <span class="badge bg-light text-dark border">{{ strtoupper($member->role) }}</span>
                    </div>
                @empty
                    <div class="text-muted small text-center py-3">No staff members assigned yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
