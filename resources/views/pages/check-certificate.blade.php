@extends('layouts.app')

@section('title', 'Online Certificate & Marksheet Verification | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Verify official Certificate and Marksheet issued by BHARAT SKILLNOVA and its authorized franchise centres. Authentic real-time database verification.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-shield-halved me-1"></i> Central Anti-Fraud Registry
            </span>
            <h1>Certificate &amp; Marksheet Verification</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Certificate &amp; Marksheet Verification</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background:#F8FAFC;">
        <div class="container">
            <!-- Quick Submenu Navigation -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('verify.certificate') }}" class="btn btn-sm bsn-btn-primary-pill px-3 py-2">
                    <i class="fa-solid fa-certificate me-1"></i> Certificate &amp; Marksheet Verification
                </a>
                <a href="{{ route('verify.student.search') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-id-card me-1 text-success"></i> Student ID Verification
                </a>
                <a href="{{ route('exam.guidelines') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-book-open-reader me-1 text-info"></i> Exam &amp; Certificate Guidelines
                </a>
                <a href="{{ route('exam.schedule') }}" class="btn btn-sm btn-outline-secondary bg-white fw-semibold px-3 py-2" style="border-radius:6px;">
                    <i class="fa-solid fa-calendar-days me-1 text-warning"></i> Exam Schedule
                </a>
            </div>

            <div class="row g-4 align-items-start">
                <!-- Left Search Box -->
                <div class="col-lg-4">
                    <div class="bg-white p-4 shadow-sm sticky-lg-top" style="top: 84px; border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #0B3D91;">
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                            <span class="bsn-circle-icon green flex-shrink-0"><i class="fa-solid fa-stamp"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-0" style="color:#0B3D91;">Live Document Lookup</h2>
                                <small class="text-muted">Instant Central Database Check</small>
                            </div>
                        </div>

                        <form action="{{ route('verify.certificate.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="verifyRegInput" class="form-label small fw-bold text-dark">
                                    Registration / Roll / Certificate / MS No. <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-hashtag text-muted"></i></span>
                                    <input type="text" id="verifyRegInput" name="registration" class="form-control" placeholder="e.g. BSN/2026/0001 or CERT-2026-0001" value="{{ $queryRegistration ?? old('registration') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="verifyFatherInput" class="form-label small fw-bold text-dark">
                                    Father's Name <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                                    <input type="text" id="verifyFatherInput" name="father" class="form-control" placeholder="Enter Father's Name" value="{{ $queryFather ?? old('father') }}">
                                </div>
                            </div>

                            <button type="submit" class="btn bsn-btn-primary-pill w-100 py-2.5 fw-bold">
                                <i class="fa-solid fa-circle-check me-2"></i> Verify Authenticity
                            </button>
                        </form>

                        <div class="mt-4 p-3 rounded-3 small" style="background:#f1f5f9; border:1px solid #e2e8f0;">
                            <strong class="d-block text-dark mb-1">
                                <i class="fa-solid fa-qrcode text-primary me-1"></i> Instant QR Verification
                            </strong>
                            <span class="text-muted" style="line-height:1.55;">
                                Every Certificate and Marksheet carries a cryptographic QR code. Scanning it opens this verified record directly.
                            </span>
                        </div>

                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center small">
                            <a href="{{ route('verify.student.search') }}" class="text-decoration-none fw-semibold" style="color:#0B3D91;">
                                Check Student ID &rarr;
                            </a>
                            <a href="{{ route('policy.grievance') }}" class="text-decoration-none text-muted">
                                Report Issue
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Pre-Search Guide OR Verification Result -->
                <div class="col-lg-8">
                    @if(isset($searched))
                        @php
                            $mainDoc = $certificate ?: $marksheet;
                            $student = $mainDoc ? $mainDoc->student : null;
                            $course = $mainDoc ? $mainDoc->course : null;
                            $centre = $mainDoc ? $mainDoc->centre : null;
                            $result = $mainDoc ? ($mainDoc->examResult ?? $mainDoc->result) : null;
                            $isRevoked = $certificate && $certificate->status === 'revoked';
                            $statusBadgeClass = $isRevoked ? 'bg-danger' : 'bg-success';
                            $statusText = $isRevoked ? 'REVOKED' : 'OFFICIALLY VERIFIED & ACTIVE';
                        @endphp

                        @if($mainDoc)
                            <div class="bg-white shadow-sm overflow-hidden mb-4" id="printableVerification" style="border-radius:12px; border:1px solid #e2e8f0;">
                                <!-- Header Banner -->
                                <div class="p-4 text-white d-flex align-items-center justify-content-between flex-wrap gap-3"
                                     style="background: {{ $isRevoked ? 'linear-gradient(135deg, #991b1b 0%, #dc2626 100%)' : 'linear-gradient(135deg, #0B3D91 0%, #154fa8 100%)' }};">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 bg-white p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px;">
                                            <i class="fa-solid {{ $isRevoked ? 'fa-ban text-danger' : 'fa-award text-warning' }} fs-3"></i>
                                        </div>
                                        <div>
                                            <span class="badge {{ $statusBadgeClass }} px-2.5 py-1 mb-1 font-monospace" style="border-radius:4px;">STATUS: {{ $statusText }}</span>
                                            <h2 class="h5 fw-bold mb-0 text-white">{{ $isRevoked ? 'REVOKED CERTIFICATE RECORD' : 'OFFICIALLY VERIFIED RECORD' }}</h2>
                                            <small class="text-white-50">Central Directorate of {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}</small>
                                        </div>
                                    </div>
                                    <div>
                                        <button type="button" onclick="window.print()" class="btn btn-light btn-sm fw-bold px-3 py-2" style="border-radius:6px;">
                                            <i class="fa-solid fa-print me-1"></i> Print Verification
                                        </button>
                                    </div>
                                </div>

                                <div class="p-4 p-md-5">
                                    @php
                                        $issuerLabel = ($certificate && ($certificate->certificate_issuer_type ?? 'bharat_skillnova') === 'external' && !empty($certificate->external_awarding_body))
                                            ? 'External Awarding Body: ' . $certificate->external_awarding_body
                                            : 'BHARAT SKILLNOVA DEVELOPMENT MISSION';
                                    @endphp

                                    <!-- Institutional Authority Badge -->
                                    <div class="alert {{ $isRevoked ? 'alert-danger' : 'alert-info' }} py-2.5 px-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2 small" style="border-radius:8px;">
                                        <div>
                                            <i class="fa-solid {{ $isRevoked ? 'fa-ban text-danger' : 'fa-shield-check text-success' }} me-1"></i>
                                            <strong>Central Verification:</strong> Issued via <strong>{{ $centre->centre_name ?? 'Authorized Academy' }}</strong> &bull; Issuer: <strong>{{ $issuerLabel }}</strong>
                                        </div>
                                        <span class="badge bg-dark font-monospace" style="border-radius:4px;">ISSUER: {{ $issuerLabel }}</span>
                                    </div>

                                    <!-- Candidate Info & Passport Photo -->
                                    <div class="row g-4 align-items-center mb-4">
                                        <div class="col-md-3 text-center">
                                            <div class="border p-1 bg-light d-inline-block shadow-sm" style="width: 112px; height: 136px; overflow: hidden; border-radius:8px;">
                                                @if(!empty($student?->photo_url))
                                                    <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover" style="border-radius:6px;" onerror="this.onerror=null;this.src='https://placehold.co/110x135?text=Photo';">
                                                @elseif(!empty($student?->photo_path) && file_exists(public_path('uploads/' . $student->photo_path)))
                                                    <img src="{{ asset('uploads/' . $student->photo_path) }}" alt="{{ $student->full_name }}" class="w-100 h-100 object-fit-cover" style="border-radius:6px;">
                                                @else
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center w-100 h-100" style="font-size: 2.6rem; border-radius:6px;">
                                                        <i class="fa-solid fa-user-graduate"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mt-2 fw-bold text-dark small">{{ $student->full_name ?? 'N/A' }}</div>
                                            <span class="badge {{ $statusBadgeClass }} mt-1" style="border-radius:4px;">{{ ucfirst($statusText) }}</span>
                                        </div>

                                        <div class="col-md-9">
                                            <div class="row g-3 small">
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Student Full Name</span>
                                                    <strong class="text-dark fs-6">{{ $student->full_name ?? 'N/A' }}</strong>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Father's Name</span>
                                                    <strong class="text-dark fs-6">{{ $student->father_name ?? 'N/A' }}</strong>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Registration Number</span>
                                                    <code class="text-primary fw-bold fs-6">{{ $student->registration_no ?? 'N/A' }}</code>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Roll Number</span>
                                                    <code class="text-primary fw-bold fs-6">{{ $student->roll_no ?? 'N/A' }}</code>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Certificate Number</span>
                                                    <strong class="text-danger font-monospace">{{ $certificate->certificate_no ?? 'N/A' }}</strong>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Marksheet Serial / MS No.</span>
                                                    <strong class="text-dark font-monospace">{{ $marksheet->marksheet_no ?? 'N/A' }}</strong>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Date of Issue</span>
                                                    <strong class="text-dark">{{ $mainDoc->issue_date ? $mainDoc->issue_date->format('d M, Y') : 'N/A' }}</strong>
                                                </div>
                                                <div class="col-sm-6">
                                                    <span class="text-muted d-block">Issuing Study Centre</span>
                                                    <strong class="text-dark">{{ $centre->centre_name ?? 'Bharat SkillNova Authorized Centre' }} ({{ $centre->centre_code ?? 'MAIN' }})</strong>
                                                </div>
                                                <div class="col-12">
                                                    <span class="text-muted d-block">Franchise Centre Location</span>
                                                    <span class="text-secondary">{{ $centre->address ?? ($centre->city . ', ' . ($centre->state->name ?? 'India')) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Academic Course & Evaluation -->
                                    <div class="p-4 mb-4" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                        <div class="row align-items-center text-center g-3">
                                            <div class="col-md-4 border-end-md">
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.72rem;">Certified Course</small>
                                                <h3 class="h6 fw-bold mb-1 mt-1" style="color:#0B3D91;">{{ $course->course_name ?? 'Diploma Course' }}</h3>
                                                <span class="badge bg-secondary" style="border-radius:4px;">Duration: {{ $course->duration ?? '12 Months' }}</span>
                                            </div>
                                            <div class="col-md-4 border-end-md">
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.72rem;">Total Marks Evaluation</small>
                                                <div class="h4 fw-bold text-dark mb-0 mt-1">
                                                    {{ $result->total_marks_obtained ?? 'N/A' }} / {{ $result->total_max_marks ?? 'N/A' }}
                                                </div>
                                                <small class="text-success fw-bold">Percentage: {{ $result->percentage ?? 'N/A' }}%</small>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.72rem;">Grade Awarded</small>
                                                <div class="h3 fw-bold text-success mb-0 mt-1">{{ $result->grade ?? 'A' }}</div>
                                                <span class="badge bg-success-subtle text-success" style="border-radius:4px;">Result: {{ strtoupper($result->result_status ?? 'PASSED') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Subject Marks Table -->
                                    @if($result && $result->subjectResults && $result->subjectResults->isNotEmpty())
                                        <div class="mb-4">
                                            <h3 class="h6 fw-bold text-dark mb-2">
                                                <i class="fa-solid fa-list-check text-primary me-2"></i>Subject Performance Breakdown
                                            </h3>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered mb-0 small text-center align-middle">
                                                    <thead style="background:#0B3D91; color:#fff;">
                                                        <tr>
                                                            <th class="text-start">Subject / Module</th>
                                                            <th>Theory</th>
                                                            <th>Practical</th>
                                                            <th>Viva</th>
                                                            <th>Total Obtained</th>
                                                            <th>Max Marks</th>
                                                            <th>Grade</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($result->subjectResults as $sr)
                                                            <tr>
                                                                <td class="text-start fw-semibold">{{ $sr->subject->subject_name ?? 'Module' }}</td>
                                                                <td>{{ $sr->theory_obtained }}</td>
                                                                <td>{{ $sr->practical_obtained }}</td>
                                                                <td>{{ $sr->viva_obtained }}</td>
                                                                <td class="fw-bold text-primary">{{ $sr->total_obtained }}</td>
                                                                <td>{{ $sr->max_marks }}</td>
                                                                <td><span class="badge bg-success" style="border-radius:4px;">{{ $sr->grade ?? 'A' }}</span></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Digital Security Seal -->
                                    <div class="p-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2 small" style="border:1px solid #e2e8f0; border-radius:8px;">
                                        <div>
                                            <span class="text-muted d-block">Cryptographic Token / Validation Hash</span>
                                            <code class="text-break">{{ $mainDoc->verification_token ?? ($mainDoc->security_hash ?? hash('sha256', $mainDoc->id)) }}</code>
                                        </div>
                                        <span class="badge bg-dark text-white px-3 py-2 font-monospace" style="border-radius:4px;">
                                            AUTHORIZED BY: BHARAT SKILLNOVA
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-white shadow-sm p-4 p-md-5 text-center" style="border-radius:12px; border:1px solid #fecaca; border-top:4px solid #dc2626;">
                                <div class="bsn-circle-icon mx-auto mb-3" style="background:#fef2f2; color:#dc2626; width:64px; height:64px; font-size:1.8rem;">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                </div>
                                <h2 class="h4 fw-bold text-danger mb-2">No Genuine Record Found</h2>
                                <p class="text-muted small mb-3 mx-auto" style="max-width:520px;">
                                    No verified certificate or marksheet was found in the central registry matching:
                                    <code class="bg-light px-2 py-1 rounded text-danger fw-bold">{{ $queryRegistration }}</code>
                                    @if(!empty($queryFather)) with Father's Name: <code class="bg-light px-2 py-1 rounded">{{ $queryFather }}</code> @endif.
                                </p>
                                <div class="alert alert-warning d-inline-block small text-start mb-3" style="border-radius:8px; max-width:560px;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                    <strong>Anti-Fraud Notice:</strong> Double-check the Certificate / Registration number for typos. If you suspect a counterfeit document, report it to <a href="mailto:info@bharatskillnova.com" class="fw-bold text-dark">info@bharatskillnova.com</a>.
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Pre-search Helpful Overview -->
                        <div class="bg-white p-4 p-md-5 shadow-sm mb-4" style="border-radius:12px; border:1px solid #e2e8f0;">
                            <span class="badge px-2.5 py-1 mb-2 fw-semibold" style="background:#eff6ff; color:#0B3D91; border-radius:4px;">HOW IT WORKS</span>
                            <h2 class="h4 fw-bold mb-2" style="color:#0B3D91;">Verify Academic Credentials in Seconds</h2>
                            <p class="small text-muted mb-4" style="line-height:1.65;">
                                Employers, universities, and students can authenticate any Certificate or Marksheet issued through Bharat SkillNova Development Mission and its authorized franchise centres.
                            </p>

                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="p-3 h-100" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                        <span class="bsn-circle-icon blue mb-2" style="width:40px; height:40px; font-size:1rem;">1</span>
                                        <h3 class="h6 fw-bold mb-1">Enter Document No.</h3>
                                        <p class="small text-muted mb-0">Input the Registration, Roll, Certificate, or Marksheet Serial number.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 h-100" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                        <span class="bsn-circle-icon orange mb-2" style="width:40px; height:40px; font-size:1rem;">2</span>
                                        <h3 class="h6 fw-bold mb-1">Central Registry Check</h3>
                                        <p class="small text-muted mb-0">System checks active, corrected, or revoked status in real time.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 h-100" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                        <span class="bsn-circle-icon green mb-2" style="width:40px; height:40px; font-size:1rem;">3</span>
                                        <h3 class="h6 fw-bold mb-1">Print &amp; Confirm</h3>
                                        <p class="small text-muted mb-0">View student photo, course, marks, issuer, and print official verification.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px;">
                                <div class="small">
                                    <strong class="d-block" style="color:#0B3D91;">Issuer Transparency Standard</strong>
                                    <span class="text-secondary">Our registry clearly distinguishes Bharat SkillNova institutional certificates from external awarding-body certifications.</span>
                                </div>
                                <a href="{{ route('exam.guidelines') }}" class="btn btn-sm bsn-btn-primary-pill px-3 py-2 flex-shrink-0">Read Guidelines &rarr;</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <style>
    @media print {
        header, footer, .dce-page-banner, .col-lg-4, .btn, .navbar, nav {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            padding: 0 !important;
        }
        .col-lg-8 {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        #printableVerification {
            box-shadow: none !important;
            border: 2px solid #0B3D91 !important;
            page-break-inside: avoid !important;
        }
    }
    </style>
@endsection
