<!DOCTYPE html>
<html lang="en" data-mode="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin ERP - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))</title>

    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bsn-admin.css') }}?v={{ file_exists(public_path('css/bsn-admin.css')) ? filemtime(public_path('css/bsn-admin.css')) : time() }}">
    @stack('styles')
</head>
<body class="bsn-admin-body">
    @php
        $navUser = auth()->user();
        $roleHomeRoute = route('admin.dashboard');
        if ($navUser?->isExamController() && !$navUser->isAdmin()) {
            $roleHomeRoute = route('exam-controller.dashboard');
        } elseif ($navUser?->isSupport() && !$navUser->isAdmin()) {
            $roleHomeRoute = route('support-desk.dashboard');
        } elseif ($navUser?->isFranchiseOwner() && !$navUser->isAdmin()) {
            $roleHomeRoute = route('franchise-owner.dashboard');
        } elseif ($navUser?->isStaff() && !$navUser->isAdmin()) {
            $roleHomeRoute = route('faculty.dashboard');
        }
    @endphp
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- LEFT SIDEBAR (SchoolManagement ERP Style) -->
    <aside class="bsn-sidebar" id="adminSidebar" aria-label="Sidebar Navigation">
        <div class="d-flex align-items-center justify-content-between pe-2 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
            <a class="bsn-brand border-0 flex-grow-1" href="{{ $roleHomeRoute }}">
                <span class="bsn-brand-thumb">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova">
                </span>
                <span class="bsn-brand-text">
                    <strong>BHARAT SKILLNOVA</strong>
                    <small>Learn Skills. Build Bharat.</small>
                </span>
            </a>
            <button type="button" id="sidebarCloseBtn" class="btn btn-sm text-white-50 d-lg-none" aria-label="Close Sidebar">
                <i class="fa-solid fa-xmark fs-5"></i>
            </button>
        </div>

        <label class="bsn-menu-search">
            <i class="fa-solid fa-magnifying-glass small"></i>
            <input type="search" id="bsnMenuSearch" placeholder="Search Menu..." aria-label="Search Menu">
        </label>

        <nav aria-label="Admin Navigation">
            @php $navUser = auth()->user(); @endphp

            @if($navUser?->isExamController() && !$navUser->isAdmin())
            <div class="bsn-nav-group">
                <p>Examination Controller</p>
                <a class="nav-link {{ request()->routeIs('exam-controller.dashboard') ? 'active' : '' }}" href="{{ route('exam-controller.dashboard') }}">
                    <i class="fa-solid fa-gauge-high c-amber"></i> <span>Exam Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.exams.index') ? 'active' : '' }}" href="{{ route('admin.exams.index') }}">
                    <i class="fa-solid fa-calendar-days c-blue"></i> <span>Exam Scheduling</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.exams.questions*') ? 'active' : '' }}" href="{{ route('admin.exams.questions') }}">
                    <i class="fa-solid fa-circle-question c-violet"></i> <span>Question Bank</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.exams.results*') ? 'active' : '' }}" href="{{ route('admin.exams.results') }}">
                    <i class="fa-solid fa-square-poll-vertical c-green"></i> <span>Results &amp; Evaluation</span>
                </a>
            </div>
            @elseif($navUser?->isSupport() && !$navUser->isAdmin())
            <div class="bsn-nav-group">
                <p>Support &amp; Verification</p>
                <a class="nav-link {{ request()->routeIs('support-desk.dashboard') ? 'active' : '' }}" href="{{ route('support-desk.dashboard') }}">
                    <i class="fa-solid fa-gauge-high c-amber"></i> <span>Support Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.support*') ? 'active' : '' }}" href="{{ route('admin.support.index') }}">
                    <i class="fa-solid fa-headset c-blue"></i> <span>Tickets &amp; Complaints</span>
                </a>
                <a class="nav-link" href="{{ route('verify.certificate') }}" target="_blank">
                    <i class="fa-solid fa-shield-halved c-green"></i> <span>Certificate Verifier</span>
                </a>
            </div>
            @elseif($navUser?->isFranchiseOwner() && !$navUser->isAdmin())
            <div class="bsn-nav-group">
                <p>Franchise Owner</p>
                <a class="nav-link {{ request()->routeIs('franchise-owner.dashboard') ? 'active' : '' }}" href="{{ route('franchise-owner.dashboard') }}">
                    <i class="fa-solid fa-gauge-high c-amber"></i> <span>Owner Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('franchise-owner.branches*') ? 'active' : '' }}" href="{{ route('franchise-owner.branches') }}">
                    <i class="fa-solid fa-building-columns c-blue"></i> <span>Assigned Branches</span>
                </a>
                <a class="nav-link {{ request()->routeIs('franchise-owner.students*') ? 'active' : '' }}" href="{{ route('franchise-owner.students') }}">
                    <i class="fa-solid fa-user-graduate c-green"></i> <span>Branch Students</span>
                </a>
                <a class="nav-link {{ request()->routeIs('franchise-owner.fees*') ? 'active' : '' }}" href="{{ route('franchise-owner.fees') }}">
                    <i class="fa-solid fa-indian-rupee-sign c-amber"></i> <span>Fees &amp; Receipts</span>
                </a>
                <a class="nav-link {{ request()->routeIs('franchise-owner.wallet*') ? 'active' : '' }}" href="{{ route('franchise-owner.wallet') }}">
                    <i class="fa-solid fa-coins c-violet"></i> <span>Franchise Coins</span>
                </a>
            </div>
            @elseif($navUser?->isStaff() && !$navUser->isAdmin())
            <div class="bsn-nav-group">
                <p>Faculty / Teacher</p>
                <a class="nav-link {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}" href="{{ route('faculty.dashboard') }}">
                    <i class="fa-solid fa-chalkboard-user c-amber"></i> <span>Faculty Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('faculty.batches*') ? 'active' : '' }}" href="{{ route('faculty.batches') }}">
                    <i class="fa-solid fa-layer-group c-blue"></i> <span>Assigned Batches</span>
                </a>
                <a class="nav-link {{ request()->routeIs('faculty.attendance*') ? 'active' : '' }}" href="{{ route('faculty.attendance') }}">
                    <i class="fa-solid fa-calendar-check c-green"></i> <span>Attendance</span>
                </a>
                <a class="nav-link {{ request()->routeIs('faculty.marks*') ? 'active' : '' }}" href="{{ route('faculty.marks') }}">
                    <i class="fa-solid fa-pen-nib c-rose"></i> <span>Marks Entry</span>
                </a>
                <a class="nav-link {{ request()->routeIs('faculty.study-pdfs*') ? 'active' : '' }}" href="{{ route('faculty.study-pdfs.index') }}">
                    <i class="fa-solid fa-file-pdf c-amber"></i> <span>PDF Library</span>
                </a>
            </div>
            @else
            <div class="bsn-nav-group">
                <p>Platform</p>
                <a class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-gauge-high c-amber"></i> <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.centres*') ? 'active' : '' }}" href="{{ Route::has('admin.centres.index') ? route('admin.centres.index') : '#' }}">
                    <i class="fa-solid fa-building-columns c-violet"></i> <span>Franchise / Academies</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : '#' }}">
                    <i class="fa-solid fa-chart-column c-blue"></i> <span>Reports &amp; Analytics</span>
                </a>
            </div>

            <div class="bsn-nav-group">
                <p>Students &amp; Academics</p>
                <a class="nav-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}" href="{{ Route::has('admin.students.index') ? route('admin.students.index') : '#' }}">
                    <i class="fa-solid fa-user-graduate c-blue"></i> <span>Students</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.admissions*') ? 'active' : '' }}" href="{{ Route::has('admin.admissions.index') ? route('admin.admissions.index') : '#' }}">
                    <i class="fa-solid fa-id-card c-green"></i> <span>Admissions CRM</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.courses*') ? 'active' : '' }}" href="{{ Route::has('admin.courses.index') ? route('admin.courses.index') : '#' }}">
                    <i class="fa-solid fa-book-bookmark c-amber"></i> <span>Courses &amp; Syllabus</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.batches*') ? 'active' : '' }}" href="{{ Route::has('admin.batches.index') ? route('admin.batches.index') : '#' }}">
                    <i class="fa-solid fa-calendar-check c-green"></i> <span>Batches &amp; Attendance</span>
                </a>
                <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('admin.exams*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" href="#adminExamsSubmenu" role="button"
                   aria-expanded="{{ request()->routeIs('admin.exams*') ? 'true' : 'false' }}">
                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-pen-nib c-rose"></i> <span>Examinations</span></span>
                    <i class="fa-solid fa-chevron-down small opacity-75"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.exams*') ? 'show' : '' }}" id="adminExamsSubmenu">
                    <div class="py-1 ps-4">
                        <a class="nav-link py-1 small {{ request()->routeIs('admin.exams.index') ? 'active' : '' }}" href="{{ route('admin.exams.index') }}"><span>» Exam Cycles</span></a>
                        <a class="nav-link py-1 small {{ request()->routeIs('admin.exams.questions*') ? 'active' : '' }}" href="{{ route('admin.exams.questions') }}"><span>» Question Bank</span></a>
                        <a class="nav-link py-1 small {{ request()->routeIs('admin.exams.results*') && !request()->routeIs('admin.exams.results.create') ? 'active' : '' }}" href="{{ route('admin.exams.results') }}"><span>» Exam Results</span></a>
                        <a class="nav-link py-1 small {{ request()->routeIs('admin.exams.results.create') ? 'active' : '' }}" href="{{ route('admin.exams.results.create') }}"><span>» Enter Marks</span></a>
                    </div>
                </div>
                <a class="nav-link {{ request()->routeIs('admin.mock-tests*') ? 'active' : '' }}" href="{{ route('admin.mock-tests.index') }}">
                    <i class="fa-solid fa-clipboard-question c-violet"></i> <span>Mock Tests</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.study-pdfs*') ? 'active' : '' }} d-flex justify-content-between align-items-center" href="{{ route('admin.study-pdfs.index') }}">
                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-book-open-reader c-amber"></i> <span>PDF Library (Drive)</span></span>
                    @php $pendingPdfCount = \Illuminate\Support\Facades\Schema::hasTable('study_pdfs') ? \App\Models\StudyPdf::where('approval_status', 'pending')->count() : 0; @endphp
                    @if($pendingPdfCount > 0)
                        <span class="badge bg-warning text-dark rounded-pill px-2">{{ $pendingPdfCount }}</span>
                    @endif
                </a>
                <a class="nav-link {{ request()->routeIs('admin.materials*') ? 'active' : '' }}" href="{{ Route::has('admin.materials.index') ? route('admin.materials.index') : '#' }}">
                    <i class="fa-solid fa-file-pdf c-rose"></i> <span>Study Materials (LMS)</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.certificates*') ? 'active' : '' }}" href="{{ Route::has('admin.certificates.index') ? route('admin.certificates.index') : '#' }}">
                    <i class="fa-solid fa-certificate c-amber"></i> <span>Certificates &amp; QR</span>
                </a>
            </div>

            <div class="bsn-nav-group">
                <p>Finance &amp; Operations</p>
                <a class="nav-link {{ request()->routeIs('admin.fees*') ? 'active' : '' }}" href="{{ Route::has('admin.fees.index') ? route('admin.fees.index') : '#' }}">
                    <i class="fa-solid fa-indian-rupee-sign c-green"></i> <span>Fees &amp; Receipts</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.wallet*') ? 'active' : '' }}" href="{{ Route::has('admin.wallet.index') ? route('admin.wallet.index') : '#' }}">
                    <i class="fa-solid fa-coins c-blue"></i> <span>Coin Wallet &amp; Cash</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.franchise-fees*') ? 'active' : '' }}" href="{{ route('admin.franchise-fees.index') }}">
                    <i class="fa-solid fa-layer-group c-amber"></i> <span>Franchise Course Fees</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.expenses*') ? 'active' : '' }}" href="{{ Route::has('admin.expenses.index') ? route('admin.expenses.index') : '#' }}">
                    <i class="fa-solid fa-calculator c-amber"></i> <span>Expenses</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.downloads*') ? 'active' : '' }}" href="{{ Route::has('admin.downloads.index') ? route('admin.downloads.index') : '#' }}">
                    <i class="fa-solid fa-box-archive c-violet"></i> <span>Downloads &amp; Orders</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.cms.enquiries*') ? 'active' : '' }} d-flex justify-content-between align-items-center" href="{{ Route::has('admin.cms.enquiries') ? route('admin.cms.enquiries') : '#' }}">
                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-envelope-open-text c-rose"></i> <span>Enquiries &amp; Leads</span></span>
                    @php $unreadEnquiryCount = \App\Models\Enquiry::where('status', 'new')->count(); @endphp
                    @if($unreadEnquiryCount > 0)
                        <span class="badge bg-danger rounded-pill px-2">{{ $unreadEnquiryCount }}</span>
                    @endif
                </a>
                <a class="nav-link {{ request()->routeIs('admin.support*') ? 'active' : '' }}" href="{{ Route::has('admin.support.index') ? route('admin.support.index') : '#' }}">
                    <i class="fa-solid fa-headset c-blue"></i> <span>Support &amp; Verification</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}" href="{{ Route::has('admin.notifications.index') ? route('admin.notifications.index') : '#' }}">
                    <i class="fa-solid fa-bell c-amber"></i> <span>Notifications</span>
                </a>
            </div>

            <div class="bsn-nav-group">
                <p>Website &amp; System</p>
                <a class="nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}" href="{{ Route::has('admin.banners.index') ? route('admin.banners.index') : '#' }}">
                    <i class="fa-solid fa-images c-blue"></i> <span>Hero Banners</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.cms*') && !request()->routeIs('admin.cms.enquiries*') ? 'active' : '' }}" href="{{ Route::has('admin.cms.index') ? route('admin.cms.index') : '#' }}">
                    <i class="fa-solid fa-globe c-green"></i> <span>Website CMS</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}">
                    <i class="fa-solid fa-users-gear c-violet"></i> <span>Users &amp; Roles</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.authority*') ? 'active' : '' }}" href="{{ Route::has('admin.authority.index') ? route('admin.authority.index') : '#' }}">
                    <i class="fa-solid fa-signature c-blue"></i> <span>Authority &amp; Staff</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}">
                    <i class="fa-solid fa-sliders c-amber"></i> <span>Settings</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.id-card-design*') ? 'active' : '' }}" href="{{ Route::has('admin.id-card-design.index') ? route('admin.id-card-design.index') : '#' }}">
                    <i class="fa-solid fa-id-card c-blue"></i> <span>ID Card Design</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" href="{{ Route::has('admin.audit-logs.index') ? route('admin.audit-logs.index') : '#' }}">
                    <i class="fa-solid fa-clock-rotate-left c-rose"></i> <span>Audit Logs</span>
                </a>
            </div>
            @endif
        </nav>

        <div class="bsn-sidebar-footer d-flex align-items-center justify-content-between gap-2">
            <span class="d-flex align-items-center gap-2"><span class="bsn-online-dot"></span><span>Bharat SkillNova ERP</span></span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:11px;" title="Sign Out">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- WORKSPACE -->
    <div class="bsn-workspace">
        <!-- STICKY WHITE TOPBAR -->
        <header class="bsn-topbar">
            <div class="bsn-breadcrumb">
                <button type="button" class="bsn-icon-btn" id="sidebarToggle" aria-label="Toggle Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <a href="{{ $roleHomeRoute }}" class="text-decoration-none text-muted fw-semibold d-none d-sm-inline">Platform</a>
                <span class="text-muted d-none d-sm-inline">/</span>
                <strong class="text-truncate" style="max-width: 240px;">@yield('title', 'Dashboard')</strong>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" class="bsn-live-pill d-none d-md-inline-flex">
                    <span class="bsn-online-dot"></span> Public Website
                </a>
                <button type="button" class="bsn-icon-btn" id="bsnModeToggle" title="Toggle Light/Dark Mode">
                    <i class="fa-solid fa-circle-half-stroke"></i>
                </button>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle gap-2 ps-1" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; background: #0B3D91; font-size: 0.85rem;">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="d-none d-md-block text-start lh-1">
                            <div class="small fw-bold text-dark">{{ auth()->user()?->name ?? 'Administrator' }}</div>
                            <span class="text-muted" style="font-size: 11px;">{{ ucwords(str_replace('_', ' ', auth()->user()?->role ?? 'Admin')) }}</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userMenuDropdown">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold small">{{ auth()->user()?->name ?? 'Administrator' }}</div>
                            <div class="text-muted small" style="font-size: 12px;">{{ auth()->user()?->email ?? '' }}</div>
                        </li>
                        @if($navUser?->isAdmin() || $navUser?->isSuperAdmin())
                            <li><a class="dropdown-item py-2" href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"><i class="fa-solid fa-gear me-2 text-secondary"></i>Settings</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0 d-inline-block">
                    @csrf
                    <button type="submit" class="bsn-icon-btn text-danger" title="Sign Out" aria-label="Sign Out">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="bsn-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Please resolve the following errors:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bsn-footer">
            <span>BHARAT SKILLNOVA DEVELOPMENT MISSION — Central ERP</span>
            <span>Skilled India &bull; Stronger Bharat</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/bsn-admin.js') }}?v={{ file_exists(public_path('js/bsn-admin.js')) ? filemtime(public_path('js/bsn-admin.js')) : time() }}"></script>
    @stack('scripts')
</body>
</html>
