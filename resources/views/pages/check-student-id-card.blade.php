@extends('layouts.app')

@section('title', 'Student ID Card Verification | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Search and verify student identity card credentials online by Roll No, Registration No or verification token.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-id-card me-1"></i> Identity Credential Lookup
            </span>
            <h1>Student ID Card Verification</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('verify.certificate') }}">Certificate Verification</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student ID Verification</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background:#F8FAFC;">
        <div class="container">
            <!-- Quick Submenu Navigation -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('verify.certificate') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-certificate me-1 text-primary"></i> Certificate &amp; Marksheet Verification
                </a>
                <a href="{{ route('verify.student.search') }}" class="btn btn-sm bsn-btn-primary-pill px-3 py-2">
                    <i class="fa-solid fa-id-card me-1"></i> Student ID Verification
                </a>
                <a href="{{ route('exam.guidelines') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-book-open-reader me-1 text-info"></i> Exam &amp; Certificate Guidelines
                </a>
                <a href="{{ route('exam.schedule') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-calendar-days me-1 text-warning"></i> Exam Schedule
                </a>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Search Card -->
                <div class="col-lg-6">
                    <div class="bg-white p-4 p-md-5 shadow-sm h-100" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #0F9D58;">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="bsn-circle-icon green flex-shrink-0"><i class="fa-solid fa-id-card"></i></span>
                            <div>
                                <h2 class="h5 fw-bold mb-0" style="color:#0B3D91;">Student ID Card Search</h2>
                                <small class="text-muted">Verify active academy enrollment &amp; card validity</small>
                            </div>
                        </div>

                        <form action="{{ route('verify.student.search.submit') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="studentIdQuery" class="form-label small fw-bold text-dark">
                                    Roll No. / Registration No. / Card Token <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                    <input type="text" id="studentIdQuery" name="query" class="form-control" placeholder="e.g. BSN2601001 or BSN/2026/0001" required autofocus>
                                </div>
                            </div>

                            <button type="submit" class="btn bsn-btn-primary-pill w-100 py-2.5 fw-bold">
                                <i class="fa-solid fa-shield-check me-2"></i> Verify Student ID Card
                            </button>
                        </form>

                        <div class="mt-4 p-3 rounded-3 small" style="background:#f1f5f9; border:1px solid #e2e8f0;">
                            <i class="fa-solid fa-qrcode text-primary me-1"></i>
                            <strong>QR Scan Tip:</strong> Point any smartphone camera at the QR code printed on a physical Bharat SkillNova Student ID card to open the live verification status directly.
                        </div>
                    </div>
                </div>

                <!-- Verification Guide Card -->
                <div class="col-lg-6">
                    <div class="bg-white p-4 p-md-5 shadow-sm h-100 d-flex flex-column justify-content-between" style="border-radius:12px; border:1px solid #e2e8f0;">
                        <div>
                            <span class="badge px-2.5 py-1 mb-2 fw-semibold" style="background:#ecfdf5; color:#0F9D58; border-radius:4px;">LIVE STATUS CHECK</span>
                            <h2 class="h5 fw-bold mb-3" style="color:#0B3D91;">What This Verification Confirms</h2>

                            <div class="d-grid gap-3 small">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="bsn-circle-icon green flex-shrink-0" style="width:36px; height:36px; font-size:0.9rem;"><i class="fa-solid fa-check"></i></span>
                                    <div>
                                        <strong class="d-block text-dark">Active, Expired, or Revoked Status</strong>
                                        <span class="text-muted">Instantly shows whether the student's ID card is currently valid or past its validity date.</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-3">
                                    <span class="bsn-circle-icon blue flex-shrink-0" style="width:36px; height:36px; font-size:0.9rem;"><i class="fa-solid fa-building-columns"></i></span>
                                    <div>
                                        <strong class="d-block text-dark">Authorized Issuing Academy</strong>
                                        <span class="text-muted">Displays the issuing study centre name, centre code, location, and course details.</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-3">
                                    <span class="bsn-circle-icon orange flex-shrink-0" style="width:36px; height:36px; font-size:0.9rem;"><i class="fa-solid fa-user-shield"></i></span>
                                    <div>
                                        <strong class="d-block text-dark">Privacy-Safe Public Display</strong>
                                        <span class="text-muted">Shows only essential academic identity fields—no private phone numbers or fee records.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                            <span class="text-muted">Need to verify a Certificate instead?</span>
                            <a href="{{ route('verify.certificate') }}" class="btn btn-sm bsn-btn-franchise-pill px-3 py-1.5">Go to Certificate Lookup &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
