@extends('layouts.app')

@section('title', 'About Us | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Learn about Bharat SkillNova Development Mission — empowering skill academies, connecting students, and issuing QR-verified certifications across India.')

@section('content')
    <!-- Page Header Banner -->
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,138,0,0.2);color:#FFB74D;">
                <i class="fa-solid fa-building-columns me-1"></i> Skilled India &bull; Stronger Bharat
            </span>
            <h1>About {{ $instituteSettings['institute_name'] ?? 'Bharat SkillNova Development Mission' }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Main About Section -->
    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <!-- Left: Mission Narrative & 4 Ecosystem Pillars -->
                <div class="col-lg-7">
                    <div class="small fw-bold text-uppercase mb-2" style="color:#0B3D91; letter-spacing: 0.08em;">
                        Who We Are
                    </div>
                    <h2 class="fw-bold mb-3" style="font-size: clamp(1.55rem, 2.8vw, 2.25rem); line-height: 1.2;">
                        <span style="color:#0B3D91;">Empowering Academies.</span>
                        <span style="color:#FF8A00;">Connecting Students.</span>
                        <span style="color:#0F9D58;">Building Skills.</span>
                    </h2>
                    <p class="lead text-muted mb-3" style="font-size: 1.02rem;">
                        <strong>{{ $instituteSettings['institute_name'] ?? 'Bharat SkillNova Development Mission' }}</strong> is a unified education, skill development, and franchise technology platform built to modernize computer and vocational training centres across India.
                    </p>
                    <p class="text-secondary mb-3" style="line-height: 1.75;">
                        Through one central platform with strict academy-level data isolation, authorised franchise partners manage admissions, batches, faculty, attendance, fee instalments, and examinations — while students access course-specific learning resources, mock tests, marksheets, and QR-verified certificates.
                    </p>

                    <div class="row g-3 pt-2">
                        <div class="col-sm-6">
                            <div class="dce-modern-feature-card h-100">
                                <div class="dce-feature-badge" style="background: rgba(11,61,145,0.1); color: #0B3D91;">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <h3 class="dce-feature-title">Multi-Academy ERP</h3>
                                <p class="dce-feature-desc">Complete franchise onboarding, student admissions, batch schedules, fee receipts, and role-based dashboards.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dce-modern-feature-card h-100">
                                <div class="dce-feature-badge" style="background: rgba(15,157,88,0.12); color: #0F9D58;">
                                    <i class="fa-solid fa-user-graduate"></i>
                                </div>
                                <h3 class="dce-feature-title">Isolated Learning Library</h3>
                                <p class="dce-feature-desc">Academy-wise and course-wise notes, PDFs, video lessons, and assignment grading tailored to each batch.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dce-modern-feature-card h-100">
                                <div class="dce-feature-badge" style="background: rgba(255,138,0,0.14); color: #FF8A00;">
                                    <i class="fa-solid fa-laptop-code"></i>
                                </div>
                                <h3 class="dce-feature-title">Guest &amp; Formal Exams</h3>
                                <p class="dce-feature-desc">Zero-registration guest mock tests alongside formal academy exams, admit cards, and published marksheets.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dce-modern-feature-card h-100">
                                <div class="dce-feature-badge" style="background: rgba(103,70,184,0.12); color: #6746b8;">
                                    <i class="fa-solid fa-qrcode"></i>
                                </div>
                                <h3 class="dce-feature-title">QR Certificate Registry</h3>
                                <p class="dce-feature-desc">Unique certificate IDs, transparent issuer records, revocation tracking, and instant 24×7 public verification.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Brand Profile & Quick Action Card -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="position-relative" style="height: 185px; overflow: hidden;">
                            <img src="{{ asset('images/bsn/franchise-academy-exterior.webp') }}"
                                 alt="Bharat SkillNova Authorised Academy"
                                 class="w-100 h-100 object-fit-cover">
                            <div class="position-absolute inset-0 w-100 h-100 top-0 start-0" style="background: linear-gradient(180deg, rgba(11,61,145,0.15) 0%, rgba(11,61,145,0.88) 100%);"></div>
                            <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white d-flex align-items-center gap-3">
                                <div class="bg-white rounded-3 p-1.5 shadow-sm flex-shrink-0">
                                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}"
                                         alt="Bharat SkillNova"
                                         style="height: 44px; width: auto; object-fit: contain;">
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold font-poppins text-truncate">{{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}</div>
                                    <div class="small text-white-50 text-truncate">{{ $instituteSettings['institute_tagline'] ?? 'Learn Skills. Build Bharat.' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="bsn-tricolour-wave"></div>

                        <div class="card-body p-4">
                            <ul class="list-group list-group-flush small mb-4">
                                <li class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center gap-2">
                                    <span class="text-muted"><i class="fa-solid fa-location-dot text-primary me-2"></i>Head Office:</span>
                                    <span class="fw-semibold text-end text-dark">{{ $instituteSettings['corporate_address'] ?? 'New Delhi, India' }}</span>
                                </li>
                                <li class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center gap-2">
                                    <span class="text-muted"><i class="fa-solid fa-phone text-success me-2"></i>Helpline:</span>
                                    <strong class="font-monospace text-dark">{{ $instituteSettings['contact_phone'] ?? '+91 98765 43210' }}</strong>
                                </li>
                                <li class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center gap-2">
                                    <span class="text-muted"><i class="fa-solid fa-envelope text-warning me-2"></i>Email:</span>
                                    <strong class="text-dark text-break text-end">{{ $instituteSettings['contact_email'] ?? 'info@bharatskillnova.com' }}</strong>
                                </li>
                                <li class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center gap-2">
                                    <span class="text-muted"><i class="fa-solid fa-layer-group text-primary me-2"></i>Programs:</span>
                                    <span class="badge bg-primary-subtle text-primary fw-semibold">IT, Accounting, Digital &amp; Vocational</span>
                                </li>
                            </ul>

                            <div class="d-grid gap-2">
                                <a href="{{ route('courses.index') }}" class="btn btn-primary py-2.5 fw-semibold">
                                    <i class="fa-solid fa-book-open"></i> Explore Certified Courses
                                </a>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="{{ route('franchise.apply') }}" class="btn btn-dce-accent w-100 py-2">
                                            <i class="fa-solid fa-store"></i> Franchise
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('verify.certificate') }}" class="btn btn-outline-primary w-100 py-2">
                                            <i class="fa-solid fa-shield-check"></i> Verify ID
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision & Navigation Cards -->
    <section class="py-4 py-lg-5 bg-white border-top">
        <div class="container">
            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100 d-flex flex-column" style="background: #F8FAFC;">
                        <span class="bsn-circle-icon blue mb-3"><i class="fa-solid fa-bullseye"></i></span>
                        <h3 class="h6 fw-bold mb-2" style="color:#0B3D91;">Our Mission &amp; Vision</h3>
                        <p class="small text-muted mb-3 flex-grow-1">Standardizing skill education with transparent academy operations, accessible e-learning, and trusted credentials.</p>
                        <a href="{{ route('mission') }}" class="small fw-semibold text-decoration-none" style="color:#0B3D91;">Read Mission &amp; Vision &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100 d-flex flex-column" style="background: #F8FAFC;">
                        <span class="bsn-circle-icon orange mb-3"><i class="fa-solid fa-users"></i></span>
                        <h3 class="h6 fw-bold mb-2" style="color:#0B3D91;">Our Team &amp; Leadership</h3>
                        <p class="small text-muted mb-3 flex-grow-1">Dedicated academic, examination, and franchise support teams guiding partner academies across India.</p>
                        <a href="{{ route('members') }}" class="small fw-semibold text-decoration-none" style="color:#FF8A00;">Meet Our Team &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100 d-flex flex-column" style="background: #F8FAFC;">
                        <span class="bsn-circle-icon green mb-3"><i class="fa-solid fa-map-location-dot"></i></span>
                        <h3 class="h6 fw-bold mb-2" style="color:#0B3D91;">Authorised Centre Network</h3>
                        <p class="small text-muted mb-3 flex-grow-1">Locate verified Bharat SkillNova academies by state, district, or unique centre code.</p>
                        <a href="{{ route('franchise.search') }}" class="small fw-semibold text-decoration-none" style="color:#0F9D58;">Find a Centre &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
