@extends('layouts.app')

@section('title', 'ERP & Academy Panel Login | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Login to Bharat SkillNova ERP Portal for Academy Admin, Faculty, Franchise Owner, Exam Controller, Support Desk, and Super Admin.')

@section('content')
    <section class="py-4 py-lg-5" style="background: #F8FAFC;">
        <div class="container">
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
                                <i class="fa-solid fa-building-columns me-1"></i> Central ERP &amp; Academy Panel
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

                    <!-- 4 Columns x 3 Rows Feature Cards (2 cards per row on mobile) -->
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

                <!-- Right Column on Desktop, FIRST on Mobile: Tall Login + Role Switcher Card -->
                <div class="col-lg-4 order-1 order-lg-2">
                    @php
                        $roleKey = request('role', 'academy');
                        $roleMeta = [
                            'academy'     => ['Academy Panel Login', 'Access your academy dashboard and manage admissions, batches, fees, and exams.', 'fa-building-columns'],
                            'faculty'     => ['Faculty / Teacher Login', 'Mark attendance, upload study materials, grade assignments, and enter marks.', 'fa-chalkboard-user'],
                            'franchise'   => ['Franchise Owner Login', 'Monitor your assigned centres, affiliation status, payments, and branch reports.', 'fa-store'],
                            'exam'        => ['Exam Controller Login', 'Manage exam schedules, question banks, evaluation, results, and rechecking.', 'fa-file-pen'],
                            'support'     => ['Support & Verification Login', 'Resolve academy queries, student tickets, and verification requests.', 'fa-headset'],
                            'super_admin' => ['Super Admin Login', 'Head Office control over franchises, academies, finance, CMS, and audit logs.', 'fa-shield-halved'],
                        ];
                        [$loginHeading, $loginSub, $loginIcon] = $roleMeta[$roleKey] ?? $roleMeta['academy'];
                    @endphp
                    <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
                        <!-- Role Selector Pills -->
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach(['academy' => 'Academy', 'faculty' => 'Faculty', 'franchise' => 'Franchise', 'exam' => 'Exam', 'support' => 'Support', 'super_admin' => 'Super Admin'] as $rk => $rLabel)
                                <a href="{{ route('login', ['role' => $rk]) }}"
                                   class="btn btn-sm fw-semibold {{ $roleKey === $rk ? 'bsn-btn-primary-pill' : 'btn-light border text-secondary' }}"
                                   style="border-radius:6px; font-size:0.72rem; padding:4px 8px;">
                                    {{ $rLabel }}
                                </a>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">{{ $loginHeading }}</h2>
                                <p class="small text-muted mb-0">{{ $loginSub }}</p>
                            </div>
                            <i class="fa-solid {{ $loginIcon }} fs-3" style="color:#0B3D91;"></i>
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
                                <button type="submit" class="btn bsn-btn-primary-pill py-2.5">Login to Portal &rarr;</button>
                                <div class="text-center text-muted small my-1">OR</div>
                                <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-login-pill py-2 text-center">Register New Academy &rarr;</a>
                                <a href="{{ route('student.login') }}" class="btn btn-sm btn-light border fw-semibold py-2 text-center" style="border-radius:6px;">
                                    <i class="fa-solid fa-user-graduate me-1 text-primary"></i> Looking for Student Login?
                                </a>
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
                            <i class="fa-solid fa-shield-halved text-success me-1"></i> Secure Login &bull; Your data is safe with us.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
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
@endpush
