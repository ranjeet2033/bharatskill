<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA') . ' | Learn Skills. Build Bharat.')</title>
    <meta name="description" content="@yield('meta_description', 'Bharat SkillNova Development Mission — Franchise Management, Academy ERP, Student Portal, Study & Mock Test Platform, and QR Certificate Verification.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/bsn-logo.png') }}">

    <!-- Google Fonts: Poppins + Inter + Playfair Display (Locked Brand Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/bsn-public.css') }}?v={{ file_exists(public_path('css/bsn-public.css')) ? filemtime(public_path('css/bsn-public.css')) : time() }}">
    @stack('styles')
</head>
<body>

    <!-- Sticky Main Header (Reference 2) -->
    <header class="sticky-top bsn-navbar">
        <nav class="navbar navbar-expand-xl py-2">
            <div class="container-fluid px-2 px-xl-2 px-xxl-3 flex-nowrap gap-1">
                <!-- Logo Top-Left -->
                <a class="navbar-brand d-flex align-items-center gap-1 gap-xxl-2 text-decoration-none me-auto me-xl-1 min-w-0 flex-shrink-0" href="{{ route('home') }}">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova" style="height: clamp(34px, 3vw, 44px); width: auto; flex-shrink: 0;">
                    <div class="lh-1 text-truncate">
                        <div class="font-poppins fw-bold" style="font-size: clamp(0.76rem, 1.05vw, 0.94rem); letter-spacing: -0.3px;">
                            <span style="color:#0B3D91;">BHARAT</span> <span style="color:#FF8A00;">SKILL</span><span style="color:#0F9D58;">NOVA</span>
                        </div>
                        <div class="text-muted fw-semibold" style="font-size: 0.5rem; letter-spacing: 0.06em;">DEVELOPMENT MISSION</div>
                    </div>
                </a>

                <!-- Mobile Hamburger -->
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#bsnMobileNav" aria-controls="bsnMobileNav" aria-label="Toggle Navigation">
                    <i class="fa-solid fa-bars fs-4" style="color:#0B3D91;"></i>
                </button>

                <!-- Desktop Navigation (Proposed 9-Item Menu Structure) -->
                <div class="collapse navbar-collapse" id="bsnMainNav">
                    <ul class="navbar-nav mx-auto align-items-xl-center bsn-nav-list">
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('admission.*') ? 'active' : '' }}" href="{{ route('admission.apply') }}">Student Registration</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('verify.student*') ? 'active' : '' }}" href="{{ route('verify.student.search') }}">Student ID Card</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('payment.*') ? 'active' : '' }}" href="{{ route('payment.index') }}">
                                <i class="fa-solid fa-indian-rupee-sign me-1 text-warning"></i>Fee
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('student.login') || request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer">
                                Student Panel <i class="fa-solid fa-arrow-up-right-from-square ms-1 small opacity-75"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('mock-tests*') ? 'active' : '' }}" href="{{ config('bharatskillnova.destinations.mocktest', route('mock-tests.index')) }}" target="_blank" rel="noopener noreferrer">
                                Study &amp; Mock Test Portal <i class="fa-solid fa-arrow-up-right-from-square ms-1 small opacity-75"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap {{ request()->routeIs('franchise.search*') || request()->routeIs('centre.landing*') ? 'active' : '' }}" href="{{ route('franchise.search') }}">Centre Details</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bsn-nav-link text-nowrap" href="{{ route('login', ['role' => 'super_admin']) }}">Super Admin</a>
                        </li>
                    </ul>

                    <!-- Top-Right CTA Pills -->
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <div class="dropdown">
                            <button class="btn bsn-btn-login-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user me-1"></i> Login
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 p-2" style="min-width: 260px;">
                                <li class="px-2 py-1 small fw-bold text-uppercase text-muted" style="font-size: 0.68rem; letter-spacing: 0.06em;">Student &amp; Learning</li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-user-graduate me-2 text-primary"></i>Student Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ config('bharatskillnova.destinations.mocktest_login', route('mocktest.login')) }}" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-stopwatch-20 me-2 text-warning"></i>Student Mock Test Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ config('bharatskillnova.destinations.mocktest', route('mock-tests.index')) }}" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-circle-play me-2 text-success"></i>Guest Mock Test (No Login)</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li class="px-2 py-1 small fw-bold text-uppercase text-muted" style="font-size: 0.68rem; letter-spacing: 0.06em;">ERP &amp; Staff Portals</li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'academy']) }}"><i class="fa-solid fa-building-columns me-2 text-warning"></i>Academy Admin Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'faculty']) }}"><i class="fa-solid fa-chalkboard-user me-2 text-success"></i>Faculty / Teacher Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'franchise']) }}"><i class="fa-solid fa-store me-2 text-primary"></i>Franchise Owner Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'exam']) }}"><i class="fa-solid fa-file-pen me-2 text-info"></i>Exam Controller Login</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'support']) }}"><i class="fa-solid fa-headset me-2 text-secondary"></i>Support &amp; Verification</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('login', ['role' => 'super_admin']) }}"><i class="fa-solid fa-shield-halved me-2 text-danger"></i>Super Admin (Head Office)</a></li>
                            </ul>
                        </div>
                        <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-franchise-pill text-decoration-none">
                            <i class="fa-solid fa-store me-1"></i> Apply for Franchise
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Mobile Accordion Drawer -->
    <div class="offcanvas offcanvas-end bsn-mobile-drawer" tabindex="-1" id="bsnMobileNav" aria-labelledby="bsnMobileNavLabel">
        <div class="offcanvas-header border-bottom py-3">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova" style="height: 40px;">
                <div class="lh-1">
                    <div class="offcanvas-title font-poppins fw-bold" id="bsnMobileNavLabel" style="font-size:0.95rem; color:#0B3D91;">BHARAT SKILLNOVA</div>
                    <small class="text-muted fw-semibold" style="font-size:0.58rem; letter-spacing:0.08em;">DEVELOPMENT MISSION</small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="bsn-tricolour-wave" style="height:3px;"></div>
        <div class="offcanvas-body p-3">
            <div class="accordion accordion-flush bsn-mobile-accordion" id="bsnMobileAccordion">
                <a class="bsn-mob-single-link" href="{{ route('home') }}">
                    <span><i class="fa-solid fa-house me-2 text-primary"></i>Home</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ route('admission.apply') }}">
                    <span><i class="fa-solid fa-user-plus me-2 text-success"></i>Student Registration</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ route('verify.student.search') }}">
                    <span><i class="fa-solid fa-id-card me-2 text-primary"></i>Student ID Card</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ route('payment.index') }}">
                    <span><i class="fa-solid fa-indian-rupee-sign me-2 text-warning"></i>Fee</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer">
                    <span><i class="fa-solid fa-user-graduate me-2 text-primary"></i>Student Panel (Subdomain)</span>
                    <i class="fa-solid fa-arrow-up-right-from-square small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ config('bharatskillnova.destinations.mocktest', route('mock-tests.index')) }}" target="_blank" rel="noopener noreferrer">
                    <span><i class="fa-solid fa-laptop-code me-2 text-warning"></i>Study &amp; Mock Test Portal</span>
                    <i class="fa-solid fa-arrow-up-right-from-square small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ route('franchise.search') }}">
                    <span><i class="fa-solid fa-location-dot me-2 text-danger"></i>Centre Details (Short Display)</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a class="bsn-mob-single-link" href="{{ route('login', ['role' => 'super_admin']) }}">
                    <span><i class="fa-solid fa-shield-halved me-2 text-danger"></i>Super Admin</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
            </div>

            <div class="p-3 mt-3 rounded-3" style="background:#F8FAFC; border:1px solid #dbe3ef;">
                <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size:0.68rem; letter-spacing:0.06em;">Portals &amp; Role Logins</div>
                <div class="d-grid gap-2">
                    <a href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer" class="btn bsn-btn-login-pill">Student Login</a>
                    <a href="{{ route('login', ['role' => 'academy']) }}" class="btn btn-outline-primary fw-semibold" style="border-radius:6px;">Academy / Faculty / ERP Login</a>
                    <div class="row g-1.5 small text-center">
                        <div class="col-6"><a href="{{ route('login', ['role' => 'franchise']) }}" class="btn btn-sm btn-light border w-100" style="border-radius:6px;">Franchise Owner</a></div>
                        <div class="col-6"><a href="{{ route('login', ['role' => 'super_admin']) }}" class="btn btn-sm btn-light border w-100" style="border-radius:6px;">Super Admin</a></div>
                        <div class="col-6"><a href="{{ route('login', ['role' => 'exam']) }}" class="btn btn-sm btn-light border w-100" style="border-radius:6px;">Exam Controller</a></div>
                        <div class="col-6"><a href="{{ route('login', ['role' => 'support']) }}" class="btn btn-sm btn-light border w-100" style="border-radius:6px;">Support Desk</a></div>
                    </div>
                    <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-franchise-pill">Apply for Franchise</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if(session('success') || session('error'))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Tricolour Wave + Dark Blue Footer (#0B3D91) -->
    <div class="bsn-tricolour-wave mt-5"></div>
    <footer class="bsn-footer-dark pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-white border-opacity-10">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-white rounded-3 p-1"><img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova" style="height: 38px;"></div>
                        <div class="lh-1 text-white">
                            <div class="font-poppins fw-bold">BHARAT SKILLNOVA</div>
                            <small class="opacity-75" style="font-size:10px;">DEVELOPMENT MISSION</small>
                        </div>
                    </div>
                    <p class="small opacity-75 mb-3">Empowering academies and students across India with unified ERP, LMS, Mock Tests, and QR-verified certifications.</p>
                    <div class="bsn-accent-script text-warning fs-6">Learn Skills. Build Bharat.</div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bsn-footer-title">Quick Links</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li><a href="{{ config('bharatskillnova.destinations.mocktest', route('mock-tests.index')) }}" target="_blank" rel="noopener noreferrer">Study &amp; Mock Tests</a></li>
                        <li><a href="{{ route('downloads.public') }}">Downloads</a></li>
                        <li><a href="{{ route('help.centre') }}">Help Centre</a></li>
                        <li><a href="{{ Route::has('faqs') ? route('faqs') : route('contact') }}">FAQs</a></li>
                        <li><a href="{{ Route::has('news') ? route('news') : route('home') }}">News &amp; Notices</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bsn-footer-title">Franchise</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('franchise.apply') }}">Apply for Franchise</a></li>
                        <li><a href="{{ route('franchise.status') }}">Application Status</a></li>
                        <li><a href="{{ route('franchise.search') }}">Centre Locator</a></li>
                        <li><a href="{{ route('login') }}">Academy Login</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bsn-footer-title">Policies (DPDP 2023)</div>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ route('refund') }}">Refund Policy</a></li>
                        <li><a href="{{ Route::has('policy.cookie') ? route('policy.cookie') : route('privacy') }}">Cookie Policy</a></li>
                        <li><a href="{{ Route::has('policy.data-protection') ? route('policy.data-protection') : route('privacy') }}">Data Protection</a></li>
                        <li><a href="{{ Route::has('policy.grievance') ? route('policy.grievance') : route('contact') }}">Grievance Redressal</a></li>
                        <li><a href="{{ Route::has('policy.data-deletion') ? route('policy.data-deletion') : route('contact') }}">Data Deletion</a></li>
                        <li><a href="{{ Route::has('policy.disclaimer') ? route('policy.disclaimer') : route('terms') }}">Disclaimer</a></li>
                    </ul>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="bsn-footer-title"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact Us</a></div>
                    <ul class="list-unstyled d-grid gap-2 small mb-3">
                        <li><i class="fa-solid fa-phone text-warning me-2"></i>{{ $instituteSettings['contact_phone'] ?? '+91 98765 43210' }}</li>
                        <li><i class="fa-solid fa-envelope text-warning me-2"></i><a href="mailto:{{ $instituteSettings['contact_email'] ?? 'info@bharatskillnova.com' }}" class="text-decoration-none" style="color: rgba(255,255,255,0.9);">{{ $instituteSettings['contact_email'] ?? 'info@bharatskillnova.com' }}</a></li>
                        <li><i class="fa-solid fa-location-dot text-warning me-2"></i>{{ $instituteSettings['corporate_address'] ?? 'New Delhi, India' }}</li>
                        <li><a href="{{ route('contact') }}" class="text-warning fw-semibold text-nowrap">Send Enquiry / Message &rarr;</a></li>
                    </ul>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light" style="width:34px;height:34px;padding:0;border-radius:6px;" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light" style="width:34px;height:34px;padding:0;border-radius:6px;" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light" style="width:34px;height:34px;padding:0;border-radius:6px;" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light" style="width:34px;height:34px;padding:0;border-radius:6px;" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small opacity-75">
                <span>&copy; {{ date('Y') }} Bharat SkillNova Development Mission. All rights reserved.</span>
                <span>Skilled India &bull; Stronger Bharat</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('dce-state-select')) {
            const targetId = e.target.getAttribute('data-district-target');
            const distSelect = targetId ? document.getElementById(targetId) : null;
            if (!distSelect) return;
            const stateId = e.target.value;
            distSelect.innerHTML = '<option value="">Loading...</option>';
            if (!stateId) {
                distSelect.innerHTML = '<option value="">Select District</option>';
                return;
            }
            fetch('/api/districts/' + stateId)
                .then(r => r.json())
                .then(list => {
                    distSelect.innerHTML = '<option value="">Select District</option>';
                    list.forEach(d => {
                        const opt = document.createElement('option');
                        opt.value = d.id;
                        opt.textContent = d.name;
                        distSelect.appendChild(opt);
                    });
                })
                .catch(() => { distSelect.innerHTML = '<option value="">Select District</option>'; });
        }
    });
    </script>
    @stack('scripts')
</body>
</html>
