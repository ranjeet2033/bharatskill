@extends('layouts.app')

@section('title', 'Mock Test Portal Login | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%); min-height: 75vh;">
    <div class="container">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5">
                <span class="badge rounded-pill px-3 py-1.5 mb-3 fw-semibold" style="background:rgba(11,61,145,0.1);color:#0B3D91;">
                    <i class="fa-solid fa-laptop-code me-1"></i> Study &amp; Mock Test Portal (study.bharatskillnova.com)
                </span>
                <h1 class="h2 fw-bold mb-3" style="color:#0B3D91;">Registered Student Mock Test Login</h1>
                <p class="text-muted mb-4">
                    Sign in with your registered Student ID / Roll Number, Mobile, or Email and Password to access enrolled courses, notes, tests, and performance reports. Or enter instantly as a Guest for free mock tests and notes.
                </p>

                <!-- Guest Login Card (No Payment / Full Registration Required) -->
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-3" style="border-left: 4px solid #0F9D58 !important;">
                    <div class="fw-bold mb-1" style="color:#0F9D58;">
                        <i class="fa-solid fa-circle-play me-1"></i> Continue as Guest &mdash; No Login Needed
                    </div>
                    <p class="small text-muted mb-3">Access free mock tests and free study notes immediately. Name and mobile are optional.</p>
                    <form method="POST" action="{{ route('study.guest-enter') }}" class="row g-2">
                        @csrf
                        <div class="col-sm-6">
                            <input type="text" name="guest_name" class="form-control form-control-sm" placeholder="Your Name (Optional)">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="guest_mobile" class="form-control form-control-sm" placeholder="Mobile No. (Optional)">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success w-100 fw-semibold btn-sm py-2" style="background:#0F9D58;border-color:#0F9D58;border-radius:6px;">
                                <i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Continue as Guest (Free Tests &amp; Notes)
                            </button>
                        </div>
                    </form>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('student.login') }}" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius:6px;">
                        <i class="fa-solid fa-user-graduate me-1"></i> Main Student Portal
                    </a>
                    <a href="{{ route('admission.apply') }}" class="btn btn-outline-primary btn-sm fw-semibold" style="border-radius:6px;">
                        <i class="fa-solid fa-user-plus me-1"></i> New Student Registration
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <div class="bsn-circle-icon blue mx-auto mb-2"><i class="fa-solid fa-stopwatch-20"></i></div>
                        <h2 class="h5 fw-bold mb-1" style="color:#0B3D91;">Study &amp; Mock Test Sign In</h2>
                        <div class="small text-muted font-monospace">{{ parse_url(config('bharatskillnova.destinations.study', config('bharatskillnova.destinations.mocktest')), PHP_URL_HOST) ?: 'study.bharatskillnova.com' }}</div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger small py-2 mb-3">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('mocktest.login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="mockLoginId" class="form-label small fw-bold">Registration / Roll No / Mobile / Email</label>
                            <input type="text" id="mockLoginId" name="login_id" class="form-control" value="{{ old('login_id') }}" placeholder="e.g. BSN2601001 or student@email.com" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="mockPassword" class="form-label small fw-bold">Password</label>
                            <input type="password" id="mockPassword" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="mockRemember">
                                <label class="form-check-label" for="mockRemember">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="background:#0B3D91;border-color:#0B3D91;border-radius:6px;">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Enter Mock Test Portal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
