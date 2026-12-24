@extends('layouts.admin')

@section('title', 'Platform Console - BHARAT SKILLNOVA ERP')

@section('content')
@php
    $hour = (int) now()->timezone('Asia/Kolkata')->format('H');
    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
@endphp

<!-- Page Heading (SchoolManagement Style) -->
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> PLATFORM CONSOLE</div>
        <h1 class="h3 fw-bold mb-1">{{ $greeting }}, {{ auth()->user()->name }}</h1>
        <p class="text-muted small mb-0">Bharat SkillNova network overview &amp; telemetry &mdash; {{ now()->timezone('Asia/Kolkata')->format('l, F j, Y') }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="fa-solid fa-user-plus me-1"></i> New Admission
        </a>
        <a href="{{ Route::has('admin.fees.create') ? route('admin.fees.create') : route('admin.fees.index') }}" class="btn btn-success btn-sm px-3" style="background:#0F9D58;border-color:#0F9D58;">
            <i class="fa-solid fa-indian-rupee-sign me-1"></i> Collect Fee
        </a>
    </div>
</div>

@if(auth()->user()?->isSuperAdmin())
@php
    $selfRegEnabled = \App\Models\Setting::get('student_self_registration_enabled', '0') === '1';
@endphp
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body py-3 px-4 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fw-bold small text-dark"><i class="fa-solid fa-link text-primary me-1"></i> Direct Student Self-Registration Link (Hidden from Public Website)</span>
                <span class="badge {{ $selfRegEnabled ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                    {{ $selfRegEnabled ? 'ON (Active)' : 'OFF (Closed)' }}
                </span>
            </div>
            <div class="small text-muted">Share this direct URL only when needed, or turn it OFF when admissions close to prevent fake/test entries.</div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="input-group input-group-sm" style="max-width: 300px;">
                <input type="text" class="form-control bg-light font-monospace" id="superAdminStudentFormUrl" value="{{ route('admission.apply') }}" readonly>
                <button type="button" class="btn btn-outline-primary" onclick="navigator.clipboard?.writeText(document.getElementById('superAdminStudentFormUrl').value); this.innerText='Copied!';">Copy Link</button>
            </div>
            <form method="POST" action="{{ route('admin.admissions.toggle-self-registration') }}">
                @csrf
                <button type="submit" class="btn btn-sm {{ $selfRegEnabled ? 'btn-outline-danger' : 'btn-success' }} fw-semibold">
                    <i class="fa-solid {{ $selfRegEnabled ? 'fa-power-off' : 'fa-circle-check' }} me-1"></i>
                    {{ $selfRegEnabled ? 'Turn OFF' : 'Turn ON' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endif

<!-- 5-Column KPI Stat Grid -->
<section class="bsn-stat-grid" aria-label="Platform metrics">
    <a class="bsn-card bsn-stat-card" href="{{ route('admin.centres.index') }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="bsn-tile-icon blue"><i class="fa-solid fa-building-columns"></i></span>
            <span class="badge bg-primary-subtle text-primary">{{ $activeCentres }} Active</span>
        </div>
        <strong>{{ number_format($totalCentres) }}</strong>
        <span class="small fw-semibold">Authorised Academies</span>
        <svg viewBox="0 0 120 24" height="22" preserveAspectRatio="none"><path d="M0 20 Q 35 18, 65 11 T 120 4" fill="none" stroke="#0B3D91" stroke-width="2.5"/></svg>
    </a>

    <a class="bsn-card bsn-stat-card" href="{{ route('admin.students.index') }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="bsn-tile-icon green"><i class="fa-solid fa-user-graduate"></i></span>
            <span class="badge bg-success-subtle text-success">{{ $activeStudents }} Active</span>
        </div>
        <strong>{{ number_format($totalStudents) }}</strong>
        <span class="small fw-semibold">Total Students</span>
        <svg viewBox="0 0 120 24" height="22" preserveAspectRatio="none"><path d="M0 20 Q 40 16, 75 9 T 120 6" fill="none" stroke="#0F9D58" stroke-width="2.5"/></svg>
    </a>

    <a class="bsn-card bsn-stat-card" href="{{ route('admin.fees.index') }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="bsn-tile-icon teal"><i class="fa-solid fa-indian-rupee-sign"></i></span>
            <span class="badge bg-success-subtle text-success">Verified</span>
        </div>
        <strong>₹{{ number_format($collectedFees, 0) }}</strong>
        <span class="small fw-semibold">Collected Fees</span>
        <svg viewBox="0 0 120 24" height="22" preserveAspectRatio="none"><path d="M0 18 Q 35 14, 70 15 T 120 8" fill="none" stroke="#08796f" stroke-width="2.5"/></svg>
    </a>

    <a class="bsn-card bsn-stat-card" href="{{ route('admin.fees.dues') }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="bsn-tile-icon orange"><i class="fa-solid fa-hand-holding-dollar"></i></span>
            <span class="badge bg-warning-subtle text-warning">Dues</span>
        </div>
        <strong>₹{{ number_format($outstandingDues, 0) }}</strong>
        <span class="small fw-semibold">Outstanding Dues</span>
        <svg viewBox="0 0 120 24" height="22" preserveAspectRatio="none"><path d="M0 8 Q 40 12, 80 16 T 120 20" fill="none" stroke="#FF8A00" stroke-width="2.5"/></svg>
    </a>

    <a class="bsn-card bsn-stat-card" href="{{ route('admin.certificates.index') }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="bsn-tile-icon violet"><i class="fa-solid fa-certificate"></i></span>
            <span class="badge bg-danger-subtle text-danger">{{ $openTickets }} Tickets</span>
        </div>
        <strong>{{ number_format($totalCertificates) }}</strong>
        <span class="small fw-semibold">Certificates Issued</span>
        <svg viewBox="0 0 120 24" height="22" preserveAspectRatio="none"><path d="M0 18 L 40 18 L 60 8 L 80 18 L 120 18" fill="none" stroke="#6746b8" stroke-width="2.5"/></svg>
    </a>
</section>

<!-- Platform Hub + Recent Activity -->
<div class="bsn-dashboard-grid">
    <section class="bsn-card">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold mb-0">Platform Hub</h2>
                <p class="text-muted small mb-0">Quick access to all Bharat SkillNova ERP modules.</p>
            </div>
            <i class="fa-solid fa-grip text-primary"></i>
        </div>
        <div class="px-3 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="input-group input-group-sm" style="max-width: 210px;">
                <span class="input-group-text bg-transparent"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="search" id="bsnHubSearch" class="form-control" placeholder="Search tools...">
            </div>
            <div class="bsn-hub-filters">
                <button type="button" data-filter="All" class="active">All</button>
                <button type="button" data-filter="Academics">Academics</button>
                <button type="button" data-filter="Franchise">Franchise</button>
                <button type="button" data-filter="Finance">Finance</button>
                <button type="button" data-filter="System">System</button>
            </div>
        </div>
        <div class="bsn-module-grid">
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.students.index') }}">
                <span class="bsn-tile-icon blue"><i class="fa-solid fa-user-graduate"></i></span><span>Students</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.admissions.index') }}">
                <span class="bsn-tile-icon green"><i class="fa-solid fa-id-card"></i></span><span>Admissions</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.courses.index') }}">
                <span class="bsn-tile-icon orange"><i class="fa-solid fa-book-bookmark"></i></span><span>Courses</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.batches.index') }}">
                <span class="bsn-tile-icon teal"><i class="fa-solid fa-calendar-check"></i></span><span>Batches</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.exams.index') }}">
                <span class="bsn-tile-icon rose"><i class="fa-solid fa-pen-nib"></i></span><span>Examinations</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.mock-tests.index') }}">
                <span class="bsn-tile-icon violet"><i class="fa-solid fa-clipboard-question"></i></span><span>Mock Tests</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.materials.index') }}">
                <span class="bsn-tile-icon rose"><i class="fa-solid fa-file-pdf"></i></span><span>Study Materials</span>
            </a>
            <a class="bsn-module-tile" data-group="Academics" href="{{ route('admin.certificates.index') }}">
                <span class="bsn-tile-icon orange"><i class="fa-solid fa-certificate"></i></span><span>Certificates</span>
            </a>
            <a class="bsn-module-tile" data-group="Franchise" href="{{ route('admin.centres.index') }}">
                <span class="bsn-tile-icon blue"><i class="fa-solid fa-building-columns"></i></span><span>Academies</span>
            </a>
            <a class="bsn-module-tile" data-group="Franchise" href="{{ route('admin.centres.applications') }}">
                <span class="bsn-tile-icon green"><i class="fa-solid fa-file-signature"></i></span><span>Franchise Apps</span>
            </a>
            <a class="bsn-module-tile" data-group="Finance" href="{{ route('admin.fees.index') }}">
                <span class="bsn-tile-icon green"><i class="fa-solid fa-indian-rupee-sign"></i></span><span>Fees &amp; Receipts</span>
            </a>
            <a class="bsn-module-tile" data-group="Finance" href="{{ route('admin.wallet.index') }}">
                <span class="bsn-tile-icon teal"><i class="fa-solid fa-wallet"></i></span><span>Wallet Ledger</span>
            </a>
            <a class="bsn-module-tile" data-group="Finance" href="{{ route('admin.expenses.index') }}">
                <span class="bsn-tile-icon orange"><i class="fa-solid fa-calculator"></i></span><span>Expenses</span>
            </a>
            <a class="bsn-module-tile" data-group="System" href="{{ route('admin.reports.index') }}">
                <span class="bsn-tile-icon blue"><i class="fa-solid fa-chart-column"></i></span><span>Reports</span>
            </a>
            <a class="bsn-module-tile" data-group="System" href="{{ route('admin.users.index') }}">
                <span class="bsn-tile-icon violet"><i class="fa-solid fa-users-gear"></i></span><span>Users &amp; Roles</span>
            </a>
            <a class="bsn-module-tile" data-group="System" href="{{ route('admin.settings.index') }}">
                <span class="bsn-tile-icon teal"><i class="fa-solid fa-sliders"></i></span><span>Settings</span>
            </a>
        </div>
    </section>

    <section class="bsn-card d-flex flex-column">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold mb-0">Live Audit &amp; Activity</h2>
                <p class="text-muted small mb-0">Latest system actions across academies</p>
            </div>
            <a href="{{ route('admin.audit-logs.index') }}" class="small fw-semibold text-decoration-none">View All</a>
        </div>
        <div class="p-2 flex-grow-1">
            @forelse($recentAuditLogs as $log)
                <div class="d-flex align-items-center gap-2 p-2 border-bottom">
                    <span class="bsn-tile-icon blue" style="width:32px;height:32px;font-size:12px;"><i class="fa-solid fa-bolt"></i></span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="small fw-semibold text-truncate">{{ ucfirst($log->action ?? 'Activity') }} &mdash; {{ class_basename($log->model_type ?? 'Record') }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $log->user->name ?? 'System' }} &bull; {{ $log->created_at?->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-muted small">No recent audit activity recorded yet.</div>
            @endforelse
        </div>
    </section>
</div>

<!-- Recent Admissions & Fee Collections -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Recent Admissions</h2>
                <a href="{{ route('admin.admissions.index') }}" class="small fw-semibold text-decoration-none">All Admissions</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Student</th><th>Course</th><th>Academy</th><th>Fee</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentAdmissions as $adm)
                            <tr>
                                <td class="fw-semibold">{{ $adm->student->name ?? 'N/A' }}</td>
                                <td>{{ $adm->course->short_name ?? $adm->course->name ?? 'Course' }}</td>
                                <td>{{ $adm->centre->centre_code ?? 'HO' }}</td>
                                <td class="fw-semibold text-success">₹{{ number_format((float)$adm->net_fee, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No recent admissions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="bsn-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Recent Fee Collections</h2>
                <a href="{{ route('admin.fees.index') }}" class="small fw-semibold text-decoration-none">All Receipts</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Receipt</th><th>Student</th><th>Mode</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $pay)
                            <tr>
                                <td class="font-monospace">{{ $pay->receipt_no ?? ('#'.$pay->id) }}</td>
                                <td class="fw-semibold">{{ $pay->student->name ?? 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ strtoupper($pay->payment_mode ?? 'CASH') }}</span></td>
                                <td class="fw-bold text-success">₹{{ number_format((float)$pay->amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No recent fee collections.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
