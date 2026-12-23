@extends('layouts.app')

@section('title', 'Admission Application Status | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Track your online student admission application status, roll number assignment, and download acknowledgement slip at Bharat SkillNova.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Live Application Tracker
            </span>
            <h1>Admission Application Status</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.login') }}">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Admission Status</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background-color: #F8FAFC;">
        <div class="container">
            <!-- Quick Submenu Navigation -->
            <div class="bsn-subnav-bar">
                <a href="{{ route('student.login') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-user-graduate text-primary"></i><span>Student Login</span>
                </a>
                <a href="{{ route('admission.apply') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-user-plus text-success"></i><span>New Registration</span>
                </a>
                <a href="{{ route('mock-tests.index') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-laptop-code text-warning"></i><span>Study &amp; Mock Tests</span>
                </a>
                <a href="{{ route('admission.status') }}" class="bsn-subnav-link active">
                    <i class="fa-solid fa-magnifying-glass"></i><span>Admission Status</span>
                </a>
            </div>

            <!-- Search Card -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius:12px; border:1px solid #e2e8f0; border-top:3px solid #0B3D91;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="bsn-circle-icon blue flex-shrink-0"><i class="fa-solid fa-file-circle-check"></i></span>
                            <div>
                                <h2 class="h5 fw-bold mb-0" style="color:#0B3D91;">Track Your Admission Application</h2>
                                <small class="text-muted">Enter your Application Number (e.g., APP-2026-XXXX) or registered Mobile Number.</small>
                            </div>
                        </div>

                        <form action="{{ route('admission.status.submit') }}" method="POST">
                            @csrf
                            <div class="row g-2">
                                <div class="col-12 col-sm-8">
                                    <label for="admissionStatusInput" class="visually-hidden">Application Number or Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                        <input type="text" id="admissionStatusInput" name="application_no" class="form-control font-monospace"
                                               placeholder="Enter Application No. or Mobile No."
                                               value="{{ request('application_no') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4 d-grid">
                                    <button class="btn bsn-btn-franchise-pill fw-bold py-2" type="submit">
                                        Check Status &rarr;
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if(request()->filled('application_no'))
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        @if($application)
                            <div class="bg-white shadow-sm overflow-hidden" style="border-radius:12px; border:1px solid #e2e8f0;">
                                <!-- Status Header -->
                                <div class="p-4 text-white text-center"
                                     style="background: {{ $application->status === 'approved' ? 'linear-gradient(135deg, #0F9D58 0%, #15803d 100%)' : ($application->status === 'rejected' ? 'linear-gradient(135deg, #991b1b 0%, #dc2626 100%)' : 'linear-gradient(135deg, #0B3D91 0%, #154fa8 100%)') }};">
                                    <div class="mb-2">
                                        @if($application->status === 'approved')
                                            <i class="fa-solid fa-circle-check fa-2x"></i>
                                        @elseif($application->status === 'rejected')
                                            <i class="fa-solid fa-circle-xmark fa-2x"></i>
                                        @else
                                            <i class="fa-solid fa-clock-rotate-left fa-2x"></i>
                                        @endif
                                    </div>
                                    <h3 class="h4 fw-bold mb-1">
                                        @if($application->status === 'approved')
                                            Application Approved &amp; Registered!
                                        @elseif($application->status === 'rejected')
                                            Application Rejected
                                        @else
                                            Application Under Scrutiny
                                        @endif
                                    </h3>
                                    <div class="opacity-75 font-monospace small">APPLICATION NO: {{ $application->application_no }}</div>
                                </div>

                                <div class="p-4 p-md-5">
                                    @if($application->status === 'approved')
                                        <div class="alert alert-success border-0 mb-4 small" style="border-radius:8px;">
                                            <i class="fa-solid fa-check me-2"></i>
                                            <strong>Congratulations!</strong> Your admission application has been approved and registered. Your official roll number and registration details have been issued.
                                        </div>

                                        @if($application->convertedStudent)
                                            <div class="p-4 mb-4 text-center" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                                <div class="text-muted small text-uppercase fw-bold">Assigned Roll Number</div>
                                                <div class="h3 fw-bold font-monospace mb-1 mt-1" style="color:#0B3D91;">{{ $application->convertedStudent->roll_no }}</div>
                                                <div class="font-monospace text-secondary small mb-3">REG NO: {{ $application->convertedStudent->registration_no }}</div>
                                                <a href="{{ route('student.login') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login to Student Portal
                                                </a>
                                            </div>
                                        @endif
                                    @elseif($application->status === 'rejected')
                                        <div class="alert alert-danger border-0 mb-4 small" style="border-radius:8px;">
                                            <h4 class="h6 fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Rejection Reason</h4>
                                            <p class="mb-0">{{ $application->rejection_reason ?? 'Your application did not meet the eligibility or document verification requirements.' }}</p>
                                        </div>
                                    @else
                                        <div class="alert alert-warning border-0 mb-4 small" style="border-radius:8px;">
                                            <i class="fa-solid fa-hourglass-half me-2"></i>
                                            Your application was submitted on <strong>{{ $application->created_at->format('d M, Y') }}</strong> and is currently being reviewed by the academy team. Roll number will be assigned upon verification.
                                        </div>
                                    @endif

                                    <!-- Responsive Application Summary Grid -->
                                    <div class="row g-3 small p-3 mb-4" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Applicant Full Name</span>
                                            <strong class="text-dark">{{ $application->applicant_name }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Course Applied</span>
                                            <strong style="color:#0B3D91;">{{ $application->course?->course_name }} ({{ $application->course?->course_code }})</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Study Centre</span>
                                            <strong class="text-dark">{{ $application->centre?->centre_name }}</strong>
                                            <span class="badge bg-light text-muted border ms-1">{{ $application->centre?->centre_code }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Mobile Number</span>
                                            <strong class="text-dark">{{ $application->mobile }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Submission Date</span>
                                            <strong class="text-dark">{{ $application->created_at->format('d M, Y h:i A') }}</strong>
                                        </div>
                                    </div>

                                    <!-- Action Bar -->
                                    <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <a href="{{ route('admission.acknowledgement', $application->application_no) }}" target="_blank" class="btn btn-outline-primary fw-semibold px-4 py-2" style="border-radius:6px;">
                                            <i class="fa-solid fa-print me-1"></i> Print Acknowledgement Slip
                                        </a>
                                        @if($application->status === 'approved' && $application->convertedStudent)
                                            <a href="{{ route('student.login') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                                <i class="fa-solid fa-right-to-bracket me-1"></i> Student Portal Login
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="bg-white shadow-sm p-4 p-md-5 text-center" style="border-radius:12px; border:1px solid #e2e8f0;">
                                <span class="bsn-circle-icon orange mx-auto mb-3"><i class="fa-solid fa-file-circle-question"></i></span>
                                <h3 class="h5 fw-bold text-dark mb-2">No Application Found</h3>
                                <p class="text-muted small mb-4">We could not locate any admission application matching "<strong>{{ request('application_no') }}</strong>". Please verify the application number or mobile number.</p>
                                <a href="{{ route('admission.apply') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                    <i class="fa-solid fa-plus me-1"></i> Apply for New Admission
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Pre-search 3-Step Guide -->
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="bg-white p-3 h-100 shadow-sm" style="border-radius:10px; border:1px solid #e2e8f0;">
                                    <span class="bsn-circle-icon blue mb-2" style="width:36px; height:36px; font-size:0.9rem;">1</span>
                                    <h3 class="h6 fw-bold mb-1">Apply Online</h3>
                                    <p class="small text-muted mb-0">Submit your centre, course, and documents to receive an Application No.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="bg-white p-3 h-100 shadow-sm" style="border-radius:10px; border:1px solid #e2e8f0;">
                                    <span class="bsn-circle-icon orange mb-2" style="width:36px; height:36px; font-size:0.9rem;">2</span>
                                    <h3 class="h6 fw-bold mb-1">Academy Review</h3>
                                    <p class="small text-muted mb-0">Selected study centre verifies your eligibility and uploaded documents.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="bg-white p-3 h-100 shadow-sm" style="border-radius:10px; border:1px solid #e2e8f0;">
                                    <span class="bsn-circle-icon green mb-2" style="width:36px; height:36px; font-size:0.9rem;">3</span>
                                    <h3 class="h6 fw-bold mb-1">Roll No. &amp; Login</h3>
                                    <p class="small text-muted mb-0">Once approved, get your official Roll Number and log in to the Student Portal.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
