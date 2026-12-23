<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Panel Login | BHARAT SKILLNOVA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/bsn-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/bsn-public.css') }}?v={{ file_exists(public_path('css/bsn-public.css')) ? filemtime(public_path('css/bsn-public.css')) : time() }}">
</head>
<body class="bg-light">
    <!-- Compact Logo & Help Header (Reference 5) -->
    <header class="bg-white border-bottom py-2.5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova" style="height: 42px;">
                    <div class="lh-1">
                        <div class="font-poppins fw-bold" style="font-size: 1rem;">
                            <span style="color:#0B3D91;">BHARAT</span> <span style="color:#FF8A00;">SKILL</span><span style="color:#0F9D58;">NOVA</span>
                        </div>
                        <div class="text-muted fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.1em;">DEVELOPMENT MISSION</div>
                    </div>
                </a>
                <span class="vr d-none d-md-inline-block"></span>
                <span class="bsn-accent-script d-none d-md-inline" style="font-size: 0.95rem;">Learn Skills. Build Bharat.</span>
            </div>

            <div class="d-flex align-items-center gap-3 small">
                <div class="d-none d-sm-flex align-items-center gap-2">
                    <span class="bsn-circle-icon blue" style="width:32px;height:32px;font-size:0.85rem;"><i class="fa-solid fa-headset"></i></span>
                    <div><span class="text-muted d-block" style="font-size:11px;">Need Help?</span> <strong class="text-dark">{{ $instituteSettings['contact_phone'] ?? '+91 98765 43210' }}</strong></div>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                    <i class="fa-solid fa-shield-check text-success"></i> Trusted Across India
                </span>
            </div>
        </div>
    </header>

    <main class="py-4">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4 align-items-start">
                <!-- Left Column on Desktop, Second on Mobile: Navy Classroom Hero + 4x3 Feature Grid -->
                <div class="col-lg-8 order-2 order-lg-1">
                    <!-- Navy Classroom Hero with Curved Tricolour Bottom Edge (Reference 5) -->
                    <div class="position-relative rounded-4 overflow-hidden shadow-sm mb-4 text-white" style="background: #0B3D91;">
                        <img src="{{ asset('images/bsn/hero-academy-panel.webp') }}"
                             alt="Academy Administrator"
                             class="w-100 d-block"
                             style="height: 325px; object-fit: cover; object-position: 65% top; opacity: 0.94;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 p-4 p-md-5 d-flex flex-column justify-content-center"
                             style="background: linear-gradient(95deg, rgba(11,61,145,0.96) 0%, rgba(11,61,145,0.84) 48%, rgba(11,61,145,0.12) 100%);">
                            <span class="badge align-self-start rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,255,255,0.16);">
                                <i class="fa-solid fa-building-columns me-1"></i> Academy Panel
                            </span>
                            <h1 class="h2 fw-bold mb-2" style="max-width: 430px;">
                                Manage Your Academy Smarter with <span style="color:#FF8A00;">Bharat</span> <span style="color:#34d399;">SkillNova</span>
                            </h1>
                            <p class="small text-white-50 mb-3" style="max-width: 410px;">
                                Complete academy management system to handle admissions, students, batches, fees, exams and more — all in one place.
                            </p>
                            <div class="d-flex flex-wrap gap-2 small">
                                <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-2.5 py-1.5"><i class="fa-solid fa-shield-halved me-1"></i> Secure &amp; Reliable</span>
                                <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-2.5 py-1.5"><i class="fa-solid fa-bolt me-1"></i> Easy Interface</span>
                                <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-2.5 py-1.5"><i class="fa-solid fa-cloud me-1"></i> Cloud Access</span>
                            </div>
                        </div>
                        <!-- Curved Tricolour SVG Wave along bottom edge (Reference 5) -->
                        <svg viewBox="0 0 1200 70" preserveAspectRatio="none" class="position-absolute bottom-0 start-0 w-100" style="height: 44px; pointer-events: none;">
                            <path d="M0,55 Q420,68 780,34 T1200,8 L1200,70 L0,70 Z" fill="#F8FAFC"/>
                            <path d="M360,56 Q720,58 1200,6" fill="none" stroke="#FF8A00" stroke-width="5"/>
                            <path d="M380,61 Q740,63 1200,12" fill="none" stroke="#0F9D58" stroke-width="4"/>
                        </svg>
                    </div>

                    <!-- 4 Columns x 3 Rows Feature Cards (Reference 5) -->
                    <div class="mb-2">
                        <h2 class="h5 fw-bold mb-1" style="color:#0B3D91;">Key Features for Academy Panel</h2>
                        <p class="text-muted small mb-3">Everything you need to run your academy efficiently</p>
                    </div>
                    <div class="row g-2.5">
                        @php
                            $academyFeatures = [
                                ['Dashboard', 'Complete overview of your academy at a glance', 'fa-gauge-high', 'blue'],
                                ['Student Management', 'Add, edit & track student records', 'fa-users', 'green'],
                                ['Course Management', 'Manage courses, batches and syllabus', 'fa-book-open', 'orange'],
                                ['Admission & Enquiry', 'Handle new admissions and enquiries', 'fa-clipboard-list', 'purple'],
                                ['Attendance', 'Track student & faculty attendance', 'fa-calendar-check', 'green'],
                                ['Fee Management', 'Collect fees, generate receipts and manage dues', 'fa-indian-rupee-sign', 'orange'],
                                ['Examination', 'Create exams, manage results and admit cards', 'fa-file-pen', 'blue'],
                                ['Certificate Generation', 'Generate & issue certificates with unique IDs', 'fa-award', 'orange'],
                                ['Reports & Analytics', 'Get detailed reports & insights', 'fa-chart-column', 'purple'],
                                ['Faculty Management', 'Manage staff and assign courses', 'fa-chalkboard-user', 'blue'],
                                ['Digital Learning', 'Share study material & resources', 'fa-cloud-arrow-up', 'green'],
                                ['Settings & Support', 'Profile, preferences and help center', 'fa-gear', 'blue'],
                            ];
                        @endphp
                        @foreach($academyFeatures as [$title, $desc, $icon, $color])
                            <div class="col-6 col-md-3">
                                <div class="bsn-feature-card p-3 flex-column gap-2">
                                    <span class="bsn-circle-icon {{ $color }}" style="width:36px;height:36px;font-size:0.9rem;"><i class="fa-solid {{ $icon }}"></i></span>
                                    <div>
                                        <div class="fw-bold" style="font-size:0.8rem;">{{ $title }}</div>
                                        <div class="text-muted" style="font-size:11px;line-height:1.35;">{{ $desc }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Column on Desktop, FIRST on Mobile: Tall Login + Help Card -->
                <div class="col-lg-4 order-1 order-lg-2">
                    <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">Academy Panel Login</h2>
                                <p class="small text-muted mb-0">Access your academy dashboard and manage all operations in one place.</p>
                            </div>
                            <i class="fa-solid fa-building-columns fs-3" style="color:#0B3D91;"></i>
                        </div>
                        <div class="bsn-tricolour-wave rounded-pill mb-3" style="height:4px;"></div>

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="academyLoginEmail" class="form-label small fw-semibold">Mobile Number / Email ID <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" id="academyLoginEmail" name="email" class="form-control border-start-0" placeholder="Enter registered mobile or email" value="{{ old('email') }}" required autofocus>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="centrePasswordInput" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" id="centrePasswordInput" class="form-control border-start-0 border-end-0" placeholder="Enter your password" required>
                                    <button class="btn btn-outline-secondary border-start-0 bg-light" type="button" id="toggleCentrePassword" aria-label="Show or hide password">
                                        <i class="fa-solid fa-eye text-muted" id="toggleCentreIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3 small">
                                <div class="form-check mb-0">
                                    <input type="checkbox" name="remember" class="form-check-input" id="rememberCentre" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="rememberCentre">Remember Me</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold" style="color:#0B3D91;">Forgot Password?</a>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn bsn-btn-primary-pill py-2.5">Login to Academy Panel &rarr;</button>
                                <div class="text-center text-muted small my-1">OR</div>
                                <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-login-pill py-2 text-center">Register New Academy &rarr;</a>
                            </div>
                        </form>

                        <div class="mt-4 p-3 rounded-3 bg-light border">
                            <div class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-headset text-primary mt-1"></i>
                                <div class="small">
                                    <div class="fw-bold">Need Help?</div>
                                    <div class="text-muted" style="font-size:11.5px;">Call: {{ $instituteSettings['contact_phone'] ?? '+91 98765 43210' }}<br>Email: {{ $instituteSettings['official_email'] ?? 'support@bharatskillnova.com' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center small text-muted mt-3">
                            <i class="fa-solid fa-shield-check text-success me-1"></i> Secure Login &bull; Your data is safe with us.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Compact Dark-Blue Footer (Reference 5) -->
    <footer class="bsn-footer-dark py-3 mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <span>&copy; {{ date('Y') }} Bharat SkillNova Development Mission. All rights reserved.</span>
            <div class="d-flex gap-3">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('verify.certificate') }}">Certificate Verification</a>
                <a href="{{ route('contact') }}">Contact Us</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('toggleCentrePassword')?.addEventListener('click', function () {
        const input = document.getElementById('centrePasswordInput');
        const icon = document.getElementById('toggleCentreIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
    </script>
</body>
</html>
