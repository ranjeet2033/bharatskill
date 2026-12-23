@extends('layouts.app')

@section('title', 'Student Portal Login | BHARAT SKILLNOVA')

@section('content')
<!-- Seamless Full-Bleed Hero matching Reference 4 -->
<section class="position-relative overflow-hidden py-4 py-lg-5" style="background: linear-gradient(105deg, #eef4ff 0%, #f7faff 55%, #eef9f4 100%);">
    <!-- Desktop Seamless Student Portrait Backdrop (Center-aligned so left text & right form never cover her face/books) -->
    <div class="d-none d-lg-block position-absolute top-0 start-0 w-100 h-100"
         style="background: url('{{ asset('images/bsn/hero-student-portal.webp') }}') no-repeat 52% top / cover; opacity: 0.96; pointer-events: none;"></div>
    <div class="d-none d-lg-block position-absolute top-0 start-0 w-100 h-100"
         style="background: linear-gradient(90deg, rgba(240,246,255,0.95) 0%, rgba(240,246,255,0.75) 34%, rgba(240,246,255,0.05) 48%, rgba(240,246,255,0.05) 62%, rgba(240,246,255,0.88) 74%, rgba(240,246,255,0.96) 100%); pointer-events: none;"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <!-- Left Headline & 4 Feature Pills -->
            <div class="col-lg-5 order-1">
                <span class="badge rounded-pill px-3 py-2 mb-3 bg-white shadow-sm border" style="color:#0B3D91;">
                    <i class="fa-solid fa-graduation-cap me-1"></i> Student Portal
                </span>
                <h1 class="display-5 fw-bold mb-2" style="line-height:1.12;">
                    <span style="color:#0B3D91;">Your Learning</span><br>
                    <span style="color:#0F9D58;">Journey Starts Here</span>
                </h1>
                <p class="text-muted mb-3 mb-lg-4" style="max-width: 420px;">
                    Access your courses, study materials, exams, results and more — all in one place.
                </p>

                <div class="d-none d-lg-flex flex-wrap gap-3 mb-2 small fw-semibold">
                    <span class="d-inline-flex align-items-center gap-2"><span class="bsn-circle-icon blue" style="width:32px;height:32px;font-size:0.85rem;"><i class="fa-solid fa-laptop"></i></span> Learn Anytime</span>
                    <span class="d-inline-flex align-items-center gap-2"><span class="bsn-circle-icon green" style="width:32px;height:32px;font-size:0.85rem;"><i class="fa-solid fa-chart-line"></i></span> Track Progress</span>
                    <span class="d-inline-flex align-items-center gap-2"><span class="bsn-circle-icon orange" style="width:32px;height:32px;font-size:0.85rem;"><i class="fa-solid fa-award"></i></span> Get Certified</span>
                    <span class="d-inline-flex align-items-center gap-2"><span class="bsn-circle-icon purple" style="width:32px;height:32px;font-size:0.85rem;"><i class="fa-solid fa-rocket"></i></span> Build Your Future</span>
                </div>
                <div class="d-none d-lg-block text-end pe-3">
                    <span class="bsn-accent-script fs-4 d-inline-block" style="transform: rotate(-6deg);">Learn &bull; Grow &bull; Succeed</span>
                </div>
            </div>

            <!-- Spacer for Center Portrait on Desktop (Mobile compact portrait below login card) -->
            <div class="col-lg-3 order-3 order-lg-2 text-center">
                <div class="d-lg-none rounded-4 overflow-hidden shadow-sm bg-white border mx-auto" style="max-width: 320px;">
                    <img src="{{ asset('images/bsn/hero-student-portal.webp') }}"
                         alt="Bharat SkillNova Student"
                         class="w-100 d-block"
                         style="height: 230px; object-fit: cover; object-position: 50% top;">
                </div>
            </div>

            <!-- Right Student Login Card (Reference 4) -->
            <div class="col-lg-4 order-2 order-lg-3">
                <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="bsn-circle-icon blue" style="width:38px;height:38px;font-size:1rem;"><i class="fa-regular fa-user"></i></span>
                        <div>
                            <h2 class="h5 fw-bold mb-0" style="color:#0B3D91;">Student Login</h2>
                            <small class="text-muted">Access your account to continue learning</small>
                        </div>
                    </div>

                    <form action="{{ route('student.login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="studentLoginId" class="form-label small fw-semibold">Mobile Number / Email ID / Roll No <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-regular fa-user"></i></span>
                                <input type="text" id="studentLoginId" name="login_id" class="form-control border-start-0" placeholder="Mobile, Email, or Roll No" value="{{ old('login_id') }}" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="studentPasswordInput" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" id="studentPasswordInput" class="form-control border-start-0 border-end-0" placeholder="Enter your password" required>
                                <button class="btn btn-outline-secondary border-start-0 bg-light" type="button" id="toggleStudentPassword" aria-label="Show or hide password">
                                    <i class="fa-solid fa-eye text-muted" id="toggleStudentIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 small">
                            <div class="form-check mb-0">
                                <input type="checkbox" name="remember" class="form-check-input" id="rememberMe" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="rememberMe">Remember Me</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold" style="color:#0B3D91;">Forgot Password?</a>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn bsn-btn-primary-pill py-2.5">Login &rarr;</button>
                            <a href="{{ route('admission.apply') }}" class="btn bsn-btn-login-pill py-2 text-center">
                                <i class="fa-solid fa-user-plus me-1"></i> New Student Registration
                            </a>
                        </div>
                    </form>
                    <div class="mt-3 pt-3 border-top text-center small">
                        <span class="text-muted">Academy, Faculty or Admin?</span>
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1" style="color:#0B3D91;">ERP Portal Login &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Student Portal Features Grid (12 Cards - Reference 4) -->
<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">Student Portal Features</h2>
            <p class="text-muted small mb-0">Everything you need for a better learning experience</p>
        </div>
        <div class="row g-3 mb-5">
            @php
                $studentFeatures = [
                    ['My Profile', 'View & update your personal and academic details', 'fa-user', 'green'],
                    ['Enrolled Courses', 'Check your current courses and batch details', 'fa-book-open', 'blue'],
                    ['Study Material', 'Download notes, e-books and learning resources', 'fa-file-lines', 'green'],
                    ['Online Classes', 'Attend live & recorded sessions', 'fa-video', 'blue'],
                    ['Attendance', 'View your class attendance and progress', 'fa-calendar-check', 'orange'],
                    ['Exams & Admit Card', 'Access exam schedule and download admit card', 'fa-id-card', 'blue'],
                    ['Results', 'Check your exam results and performance', 'fa-chart-column', 'purple'],
                    ['Fee Details', 'View fee status, receipts and payment history', 'fa-indian-rupee-sign', 'orange'],
                    ['Certificate Download', 'Download your certificates directly', 'fa-certificate', 'blue'],
                    ['Certificate Verification', 'Verify your certificate using unique ID', 'fa-shield-halved', 'green'],
                    ['Support & Helpdesk', 'Get help for any queries or issues', 'fa-headset', 'blue'],
                    ['Notifications', 'Stay updated with latest news and announcements', 'fa-bell', 'purple'],
                ];
            @endphp
            @foreach($studentFeatures as [$title, $desc, $icon, $color])
                <div class="col-6 col-lg-3">
                    <div class="bsn-feature-card">
                        <span class="bsn-circle-icon {{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
                        <div>
                            <div class="fw-bold small mb-1">{{ $title }}</div>
                            <div class="text-muted" style="font-size:12px;">{{ $desc }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Closing Banner (Reference 4) -->
        <div class="bg-white rounded-4 p-4 shadow-sm border d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="bsn-accent-script fs-4">Skill Today, Better Tomorrow</span>
                <div class="vr d-none d-md-block"></div>
                <div>
                    <div class="fw-bold" style="color:#0B3D91;">SkillNova</div>
                    <div class="small text-muted">Learn &bull; Practice &bull; Get Certified &bull; Build Your Future</div>
                </div>
            </div>
            <a href="{{ route('courses.index') }}" class="btn bsn-btn-primary-pill px-4">Explore Courses &rarr;</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('toggleStudentPassword')?.addEventListener('click', function () {
    const input = document.getElementById('studentPasswordInput');
    const icon = document.getElementById('toggleStudentIcon');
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
