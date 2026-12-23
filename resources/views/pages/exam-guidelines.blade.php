@extends('layouts.app')

@section('title', 'Exam & Certificate Guidelines | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Official examination rules, admit card eligibility, online assessment protocol, rechecking policy, and QR certificate verification standards at Bharat SkillNova.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-file-shield me-1"></i> Examination &amp; Certification Policy
            </span>
            <h1>Exam &amp; Certificate Guidelines</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('verify.certificate') }}">Certificate Verification</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam &amp; Certificate Guidelines</li>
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
                <a href="{{ route('verify.student.search') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-id-card me-1 text-success"></i> Student ID Verification
                </a>
                <a href="{{ route('exam.guidelines') }}" class="btn btn-sm bsn-btn-primary-pill px-3 py-2">
                    <i class="fa-solid fa-book-open-reader me-1"></i> Exam &amp; Certificate Guidelines
                </a>
                <a href="{{ route('exam.schedule') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-calendar-days me-1 text-warning"></i> Exam Schedule
                </a>
            </div>

            <!-- 4 Core Policy Pillars -->
            <div class="row g-3 g-lg-4 mb-4">
                <div class="col-md-6">
                    <div class="bg-white p-4 h-100 shadow-sm" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #0B3D91;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="bsn-circle-icon blue flex-shrink-0"><i class="fa-solid fa-id-badge"></i></span>
                            <div>
                                <span class="text-uppercase fw-bold small" style="color:#0B3D91; font-size:0.72rem; letter-spacing:0.06em;">Stage 01</span>
                                <h2 class="h5 fw-bold mb-0">Admit Card &amp; Eligibility</h2>
                            </div>
                        </div>
                        <ul class="small text-secondary ps-3 mb-0 d-grid gap-2" style="line-height:1.6;">
                            <li>Only students with an active academy enrolment and approved batch assignment are eligible for formal examinations.</li>
                            <li>Required minimum attendance and cleared fee milestones must be updated by the Academy Admin prior to exam scheduling.</li>
                            <li>Official Admit Cards with QR verification codes can be downloaded directly from the <strong>Student Portal</strong>.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-white p-4 h-100 shadow-sm" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #FF8A00;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="bsn-circle-icon orange flex-shrink-0"><i class="fa-solid fa-laptop-file"></i></span>
                            <div>
                                <span class="text-uppercase fw-bold small" style="color:#FF8A00; font-size:0.72rem; letter-spacing:0.06em;">Stage 02</span>
                                <h2 class="h5 fw-bold mb-0">Online &amp; Offline Assessments</h2>
                            </div>
                        </div>
                        <ul class="small text-secondary ps-3 mb-0 d-grid gap-2" style="line-height:1.6;">
                            <li>Online examinations enforce a server-side countdown timer, question palette, mark-for-review, and automatic answer saving.</li>
                            <li>Offline theory, practical lab, and viva marks are entered by authorized Faculty and reviewed by the Examination Controller.</li>
                            <li>Duplicate or post-deadline exam submissions are automatically prevented to preserve assessment integrity.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-white p-4 h-100 shadow-sm" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #0F9D58;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="bsn-circle-icon green flex-shrink-0"><i class="fa-solid fa-chart-simple"></i></span>
                            <div>
                                <span class="text-uppercase fw-bold small" style="color:#0F9D58; font-size:0.72rem; letter-spacing:0.06em;">Stage 03</span>
                                <h2 class="h5 fw-bold mb-0">Result Publication &amp; Rechecking</h2>
                            </div>
                        </div>
                        <ul class="small text-secondary ps-3 mb-0 d-grid gap-2" style="line-height:1.6;">
                            <li>Draft results remain strictly hidden until formally approved and published by the Central Examination Controller.</li>
                            <li>Once published, digital marksheets with subject-wise Theory, Practical, and Viva scores appear in the Student Portal.</li>
                            <li>Students may submit rechecking or marks-correction requests through Support; full audit history is preserved.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-white p-4 h-100 shadow-sm" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #6746b8;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="bsn-circle-icon purple flex-shrink-0"><i class="fa-solid fa-qrcode"></i></span>
                            <div>
                                <span class="text-uppercase fw-bold small" style="color:#6746b8; font-size:0.72rem; letter-spacing:0.06em;">Stage 04</span>
                                <h2 class="h5 fw-bold mb-0">Certificate Issuance &amp; QR Verification</h2>
                            </div>
                        </div>
                        <ul class="small text-secondary ps-3 mb-0 d-grid gap-2" style="line-height:1.6;">
                            <li>Every certificate carries a unique serial number, issue date, issuing academy details, and a cryptographic QR verification link.</li>
                            <li><strong>Issuer Transparency:</strong> Institutional certificates issued by Bharat SkillNova and external awarding-body certificates are clearly distinguished on both the document and the public verification page.</li>
                            <li>Revoked or corrected certificates immediately reflect their updated status in the central verification registry.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Banner -->
            <div class="bg-white p-4 p-md-5 shadow-sm d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3" style="border-radius:12px; border:1px solid #e2e8f0;">
                <div>
                    <h3 class="h5 fw-bold mb-1" style="color:#0B3D91;">Ready to Verify a Credential or Check Exam Dates?</h3>
                    <p class="small text-muted mb-0">Use our instant public registry to verify any Bharat SkillNova certificate, marksheet, or student ID card.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="{{ route('verify.certificate') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                        <i class="fa-solid fa-shield-check me-1"></i> Verify Certificate
                    </a>
                    <a href="{{ route('exam.schedule') }}" class="btn bsn-btn-franchise-pill px-4 py-2">
                        <i class="fa-solid fa-calendar-days me-1"></i> View Exam Schedule
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
