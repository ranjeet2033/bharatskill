@extends('layouts.app')

@section('title', 'Student ID Card Live Verification | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold font-monospace" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-qrcode me-1"></i> QR CODE AUTHENTICATION
            </span>
            <h1>Student ID Card Verification</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('verify.student.search') }}">Student ID Lookup</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Verification Result</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background-color: #F8FAFC; min-height: 60vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">

                    @if($status === 'valid' && $student)
                        <!-- VALID STATUS CARD -->
                        <div class="bg-white shadow-sm overflow-hidden mb-4" id="printableIdVerification" style="border-radius:12px; border:1px solid #e2e8f0;">
                            <div class="p-4 text-white d-flex flex-wrap align-items-center justify-content-between gap-3"
                                 style="background: linear-gradient(135deg, #0F9D58 0%, #15803d 100%);">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-white text-success d-flex align-items-center justify-content-center shadow-sm" style="width: 56px; height: 56px; border-radius:10px;">
                                        <i class="fa-solid fa-shield-check fa-2x"></i>
                                    </div>
                                    <div>
                                        <span class="badge bg-white text-success fw-bold mb-1" style="border-radius:4px;">STATUS: VALID &amp; ACTIVE</span>
                                        <h2 class="h5 fw-bold mb-0 text-white">VALID STUDENT CREDENTIAL</h2>
                                        <small class="text-white-50">Verified against Bharat SkillNova Central Registry</small>
                                    </div>
                                </div>
                                <button type="button" onclick="window.print()" class="btn btn-light btn-sm fw-bold px-3 py-2" style="border-radius:6px;">
                                    <i class="fa-solid fa-print me-1"></i> Print
                                </button>
                            </div>

                            <div class="p-4 p-md-5">
                                <!-- Issuing Franchise Header -->
                                <div class="p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center gap-3" style="background-color: #f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                    <div class="text-center">
                                        @if($centre && !empty($centre->centre_logo_url))
                                            <img src="{{ $centre->centre_logo_url }}" alt="{{ $centre->centre_name }}" class="bg-white p-1 border shadow-sm" style="max-height: 54px; max-width: 80px; object-fit: contain; border-radius:8px;">
                                        @else
                                            <div class="text-white d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px; background:#0B3D91; border-radius:8px;">
                                                <i class="fa-solid fa-building-columns fs-5"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-center text-md-start">
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Issuing Franchise / Study Centre</div>
                                        <h3 class="h5 fw-bold text-dark mb-1">{{ $centre->centre_name ?? 'AUTHORIZED STUDY CENTRE' }}</h3>
                                        <div class="small fw-semibold" style="color:#0B3D91;">
                                            <i class="fa-solid fa-certificate me-1 text-warning"></i> Authorized by {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}
                                        </div>
                                        <div class="small text-muted mt-1" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $centre->centre_address ?? ($centre->district?->name . ', ' . ($centre->state?->name ?? 'India')) }}
                                            &bull; Centre Code: <strong class="text-dark font-monospace">{{ $centre->centre_code ?? 'MAIN' }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Student Particulars -->
                                <div class="row g-4 align-items-center mb-4">
                                    <div class="col-12 col-sm-4 text-center">
                                        <div class="d-inline-block p-1 border border-2 border-success bg-white shadow-sm" style="width: 120px; height: 142px; overflow: hidden; border-radius:10px;">
                                            @if($student->photo_url)
                                                <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover" style="border-radius:8px;" onerror="this.onerror=null;this.src='https://placehold.co/120x140?text=Photo';">
                                            @else
                                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted bg-light" style="border-radius:8px;">
                                                    <i class="fa-solid fa-user-graduate fs-1 opacity-50"></i>
                                                    <span style="font-size: 0.65rem;" class="mt-1">Verified</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge bg-success-subtle text-success border border-success px-3 py-1 fw-bold" style="border-radius:4px;">
                                                <i class="fa-solid fa-circle-check me-1"></i> VALID CARD
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-8">
                                        <h3 class="h4 fw-bold text-dark text-uppercase mb-1">{{ $student->full_name }}</h3>
                                        <div class="fw-bold mb-3" style="color:#0B3D91;">
                                            {{ $course->course_name ?? 'Skill Development Course' }}
                                            @if($course && $course->course_code)
                                                <span class="text-muted font-monospace small">({{ $course->course_code }})</span>
                                            @endif
                                        </div>

                                        <div class="row g-3 small">
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Student ID / Roll No</span>
                                                <strong class="font-monospace text-dark">{{ $student->roll_no ?? $student->registration_no }}</strong>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Registration No</span>
                                                <strong class="font-monospace text-dark">{{ $student->registration_no }}</strong>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Father's Name</span>
                                                <strong class="text-dark">{{ $student->father_name }}</strong>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Admission Date</span>
                                                <strong class="text-dark">{{ $admission?->admission_date ? \Carbon\Carbon::parse($admission->admission_date)->format('d M, Y') : 'N/A' }}</strong>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Card Validity / Expiry</span>
                                                <strong class="text-success">{{ $student->calculated_expiry_date ? $student->calculated_expiry_date->format('d M, Y') : 'Valid' }}</strong>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Verification Token</span>
                                                <code class="text-break" style="font-size:0.75rem;">{{ $student->verification_token }}</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-top pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                                    <div>
                                        <i class="fa-solid fa-building me-1 text-primary"></i> Head Office: {{ $instituteSettings['corporate_address'] ?? 'New Delhi, India' }}
                                    </div>
                                    <div class="font-monospace text-success fw-bold">
                                        <i class="fa-solid fa-lock me-1"></i> SECURE LIVE RECORD
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($status === 'expired' && $student)
                        <!-- EXPIRED STATUS CARD -->
                        <div class="bg-white shadow-sm overflow-hidden mb-4" style="border-radius:12px; border:1px solid #fed7aa;">
                            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%);">
                                <div class="d-inline-flex align-items-center justify-content-center bg-white text-warning shadow-sm mb-2" style="width: 56px; height: 56px; border-radius:10px;">
                                    <i class="fa-solid fa-calendar-xmark fa-2x"></i>
                                </div>
                                <h2 class="h4 fw-bold mb-1">ID CARD EXPIRED</h2>
                                <p class="small mb-0 text-white-50">This student identity credential has passed its validity period.</p>
                            </div>

                            <div class="p-4 p-md-5">
                                <div class="alert alert-warning border-0 mb-4 small" style="border-radius:8px;">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    <strong>Card Validity Expired:</strong> Valid until <strong>{{ $student->calculated_expiry_date ? $student->calculated_expiry_date->format('d M, Y') : 'Past Date' }}</strong>. Please contact <strong>{{ $centre->centre_name ?? 'Study Centre' }}</strong> for renewal.
                                </div>

                                <div class="row g-3 align-items-center small">
                                    <div class="col-sm-4 text-center">
                                        <div class="d-inline-block p-1 border border-2 border-warning bg-white shadow-sm" style="width: 110px; height: 130px; overflow: hidden; border-radius:8px;">
                                            @if($student->photo_url)
                                                <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover" style="border-radius:6px;">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-light">
                                                    <i class="fa-solid fa-user-graduate fs-1"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-8">
                                        <h3 class="h5 fw-bold text-dark mb-1">{{ $student->full_name }}</h3>
                                        <div class="text-muted mb-2">ID: <span class="font-monospace fw-bold text-dark">{{ $student->roll_no ?? $student->registration_no }}</span></div>
                                        <div class="text-muted">Centre: <strong>{{ $centre->centre_name ?? 'N/A' }}</strong></div>
                                        <div class="text-muted">Authorization: <strong>{{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($status === 'revoked' && $student)
                        <!-- REVOKED STATUS CARD -->
                        <div class="bg-white shadow-sm overflow-hidden mb-4" style="border-radius:12px; border:1px solid #fecaca;">
                            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                                <div class="d-inline-flex align-items-center justify-content-center bg-white text-danger shadow-sm mb-2" style="width: 56px; height: 56px; border-radius:10px;">
                                    <i class="fa-solid fa-ban fa-2x"></i>
                                </div>
                                <h2 class="h4 fw-bold mb-1">ID CARD REVOKED / SUSPENDED</h2>
                                <p class="small mb-0 text-white-50">This student credential has been officially revoked or deactivated.</p>
                            </div>

                            <div class="p-4 p-md-5 text-center">
                                <p class="text-danger fw-semibold small mb-3">Notice: This credential is no longer recognized as an active student identity pass.</p>
                                <div class="p-3 bg-light text-start small mx-auto" style="max-width:480px; border-radius:8px; border:1px solid #e2e8f0;">
                                    <div><strong>Student Name:</strong> {{ $student->full_name }}</div>
                                    <div><strong>Student ID:</strong> {{ $student->roll_no ?? $student->registration_no }}</div>
                                    <div><strong>Issuing Centre:</strong> {{ $centre->centre_name ?? 'N/A' }}</div>
                                    <div><strong>Authorized by:</strong> {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}</div>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- INVALID / NOT FOUND STATUS CARD -->
                        <div class="bg-white shadow-sm overflow-hidden mb-4" style="border-radius:12px; border:1px solid #fecaca;">
                            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%);">
                                <div class="d-inline-flex align-items-center justify-content-center bg-white text-danger shadow-sm mb-2" style="width: 56px; height: 56px; border-radius:10px;">
                                    <i class="fa-solid fa-triangle-exclamation fa-2x"></i>
                                </div>
                                <h2 class="h4 fw-bold mb-1">INVALID VERIFICATION RECORD</h2>
                                <p class="small mb-0 text-white-50">No matching student credential found for this query or token.</p>
                            </div>

                            <div class="p-4 p-md-5 text-center">
                                <div class="alert alert-danger border-0 mb-4 small" style="border-radius:8px;">
                                    <i class="fa-solid fa-circle-xmark me-2"></i>
                                    <strong>Verification Failed:</strong> No record found for <code class="bg-white px-2 py-1 rounded text-danger fw-bold">{{ $token }}</code> in our authorized database.
                                </div>
                                <p class="text-muted small mb-0">Check the Roll Number or Registration Number for typos, or contact the issuing academy for confirmation.</p>
                            </div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('verify.student.search') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Verify Another Student ID
                        </a>
                        <a href="{{ route('verify.certificate') }}" class="btn btn-outline-secondary bg-white fw-semibold px-4 py-2" style="border-radius:6px;">
                            Certificate &amp; Marksheet Lookup
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
    @media print {
        header, footer, .dce-page-banner, .btn {
            display: none !important;
        }
        body { background: #fff !important; }
    }
    </style>
@endsection
