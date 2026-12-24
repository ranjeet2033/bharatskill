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
                    <li class="breadcrumb-item"><a href="{{ config('bharatskillnova.student_host') ? config('bharatskillnova.destinations.student') : route('student.login') }}">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Admission Status</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background-color: #F8FAFC;">
        <div class="container">
            <!-- Quick Submenu Navigation -->
            <div class="bsn-subnav-bar mb-4">
                <a href="{{ config('bharatskillnova.student_host') ? config('bharatskillnova.destinations.student') : route('student.login') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-user-graduate text-primary"></i><span>Student Login</span>
                </a>
                @if(\App\Models\Setting::get('student_self_registration_enabled', '0') === '1')
                    <a href="{{ route('admission.apply') }}" class="bsn-subnav-link">
                        <i class="fa-solid fa-user-plus text-success"></i><span>New Registration</span>
                    </a>
                @endif
                <a href="{{ config('bharatskillnova.study_host') ? config('bharatskillnova.destinations.study') : route('study.index') }}" target="_blank" rel="noopener noreferrer" class="bsn-subnav-link">
                    <i class="fa-solid fa-book-open text-warning"></i><span>Study</span>
                </a>
                <a href="{{ route('admission.status') }}" class="bsn-subnav-link active">
                    <i class="fa-solid fa-magnifying-glass"></i><span>Admission Status</span>
                </a>
            </div>

            <!-- Search Card -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="bsn-tricolour-wave" style="height: 4px;"></div>
                        <div class="card-body p-4 p-md-5 bg-white">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <span class="bsn-circle-icon blue flex-shrink-0" style="width:48px;height:48px;font-size:1.15rem;">
                                    <i class="fa-solid fa-file-circle-check"></i>
                                </span>
                                <div>
                                    <h2 class="h5 fw-bold mb-1" style="color:#0B3D91;">Track Your Admission Application</h2>
                                    <p class="small text-muted mb-0">Enter your Application Number (e.g., <span class="font-monospace">APP-2026-XXXX</span>) or registered 10-digit Mobile Number.</p>
                                </div>
                            </div>

                            <form action="{{ route('admission.status.submit') }}" method="POST">
                                @csrf
                                <div class="row g-2 align-items-stretch">
                                    <div class="col-12 col-sm-8">
                                        <label for="admissionStatusInput" class="visually-hidden">Application Number or Mobile Number</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                            <input type="text" id="admissionStatusInput" name="application_no"
                                                   class="form-control border-start-0 font-monospace fs-6"
                                                   placeholder="APP-2026-XXXX or Mobile No."
                                                   value="{{ request('application_no') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4 d-grid">
                                        <button class="btn bsn-btn-franchise-pill fw-bold py-2.5 fs-6" type="submit">
                                            Check Status &rarr;
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            @if(request()->filled('application_no'))
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        @if($application)
                            @php
                                $isApproved = $application->status === 'approved';
                                $isRejected = $application->status === 'rejected';
                                $headerBg = $isApproved
                                    ? 'linear-gradient(135deg, #0F9D58 0%, #15803d 100%)'
                                    : ($isRejected
                                        ? 'linear-gradient(135deg, #991b1b 0%, #dc2626 100%)'
                                        : 'linear-gradient(135deg, #0B3D91 0%, #154fa8 100%)');
                            @endphp
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                <!-- Status Header -->
                                <div class="p-4 text-white text-center" style="background: {{ $headerBg }};">
                                    <div class="mb-2">
                                        @if($isApproved)
                                            <i class="fa-solid fa-circle-check fa-2x"></i>
                                        @elseif($isRejected)
                                            <i class="fa-solid fa-circle-xmark fa-2x"></i>
                                        @else
                                            <i class="fa-solid fa-clock-rotate-left fa-2x"></i>
                                        @endif
                                    </div>
                                    <h3 class="h4 fw-bold mb-1">
                                        @if($isApproved)
                                            Application Approved &amp; Registered!
                                        @elseif($isRejected)
                                            Application Rejected
                                        @else
                                            Application Under Scrutiny
                                        @endif
                                    </h3>
                                    <div class="opacity-90 font-monospace small">APPLICATION NO: {{ $application->application_no }}</div>
                                </div>

                                <div class="card-body p-4 p-md-5 bg-white">
                                    <!-- 3-Stage Visual Progress Stepper -->
                                    <div class="row g-2 text-center mb-4">
                                        <div class="col-4">
                                            <div class="p-2 rounded-3 bg-success-subtle text-success border border-success-subtle small fw-semibold">
                                                <i class="fa-solid fa-circle-check me-1"></i> 1. Submitted
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-3 {{ $isApproved || $isRejected ? 'bg-success-subtle text-success border-success-subtle' : 'bg-warning-subtle text-dark border-warning-subtle' }} border small fw-semibold">
                                                <i class="fa-solid {{ $isApproved || $isRejected ? 'fa-circle-check' : 'fa-hourglass-half' }} me-1"></i> 2. Scrutiny
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded-3 {{ $isApproved ? 'bg-success-subtle text-success border-success-subtle' : ($isRejected ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-light text-muted') }} border small fw-semibold">
                                                <i class="fa-solid {{ $isApproved ? 'fa-award' : ($isRejected ? 'fa-circle-xmark' : 'fa-circle') }} me-1"></i>
                                                {{ $isRejected ? '3. Rejected' : '3. Approved' }}
                                            </div>
                                        </div>
                                    </div>

                                    @if($isApproved)
                                        <div class="alert alert-success border-0 mb-4 small rounded-3">
                                            <i class="fa-solid fa-check me-2"></i>
                                            <strong>Congratulations!</strong> Your admission application has been approved and registered. Your official roll number and registration details have been issued.
                                        </div>

                                        @if($application->convertedStudent)
                                            <div class="p-4 mb-4 text-center rounded-4" style="background:#f8fafc; border:1px solid #dbeafe;">
                                                <div class="text-muted small text-uppercase fw-bold">Assigned Roll Number</div>
                                                <div class="h3 fw-bold font-monospace mb-1 mt-1" style="color:#0B3D91;">{{ $application->convertedStudent->roll_no }}</div>
                                                <div class="font-monospace text-secondary small mb-3">REG NO: {{ $application->convertedStudent->registration_no }}</div>
                                                <a href="{{ config('bharatskillnova.student_host') ? config('bharatskillnova.destinations.student') : route('student.login') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login to Student Portal
                                                </a>
                                            </div>
                                        @endif
                                    @elseif($isRejected)
                                        <div class="alert alert-danger border-0 mb-4 small rounded-3">
                                            <h4 class="h6 fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Rejection Reason</h4>
                                            <p class="mb-0">{{ $application->rejection_reason ?? 'Your application did not meet the eligibility or document verification requirements.' }}</p>
                                        </div>
                                    @else
                                        <div class="alert alert-warning border-0 mb-4 small rounded-3">
                                            <i class="fa-solid fa-hourglass-half me-2"></i>
                                            Your application was submitted on <strong>{{ $application->created_at->format('d M, Y') }}</strong> and is currently being reviewed by the academy team. Roll number will be assigned upon verification.
                                        </div>
                                    @endif

                                    <!-- Application Summary Tiles -->
                                    <div class="row g-3 small mb-4">
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-3 bg-light border h-100">
                                                <span class="text-muted d-block mb-1">Applicant Full Name</span>
                                                <strong class="text-dark">{{ $application->applicant_name }}</strong>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-3 bg-light border h-100">
                                                <span class="text-muted d-block mb-1">Course Applied</span>
                                                <strong style="color:#0B3D91;">{{ $application->course?->course_name }} ({{ $application->course?->course_code }})</strong>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-3 bg-light border h-100">
                                                <span class="text-muted d-block mb-1">Study Centre</span>
                                                <strong class="text-dark">{{ $application->centre?->centre_name }}</strong>
                                                <span class="badge bg-white text-muted border ms-1">{{ $application->centre?->centre_code }}</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-3 bg-light border h-100">
                                                <span class="text-muted d-block mb-1">Mobile &amp; Submission Date</span>
                                                <strong class="text-dark d-block">{{ $application->mobile }}</strong>
                                                <span class="text-muted">{{ $application->created_at->format('d M, Y h:i A') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Bar -->
                                    <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <a href="{{ route('admission.acknowledgement', $application->application_no) }}" target="_blank" class="btn btn-outline-primary fw-semibold px-4 py-2" style="border-radius:8px;">
                                            <i class="fa-solid fa-print me-1"></i> Print Acknowledgement Slip
                                        </a>
                                        @if($isApproved && $application->convertedStudent)
                                            <a href="{{ config('bharatskillnova.student_host') ? config('bharatskillnova.destinations.student') : route('student.login') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                                <i class="fa-solid fa-right-to-bracket me-1"></i> Student Portal Login
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white">
                                <span class="bsn-circle-icon orange mx-auto mb-3"><i class="fa-solid fa-file-circle-question"></i></span>
                                <h3 class="h5 fw-bold text-dark mb-2">No Application Found</h3>
                                <p class="text-muted small mb-4">We could not locate any admission application matching "<strong>{{ request('application_no') }}</strong>". Please verify the application number or mobile number.</p>
                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    @if(\App\Models\Setting::get('student_self_registration_enabled', '0') === '1')
                                        <a href="{{ route('admission.apply') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                            <i class="fa-solid fa-plus me-1"></i> Apply for New Admission
                                        </a>
                                    @else
                                        <a href="{{ route('franchise.search') }}" class="btn bsn-btn-primary-pill px-4 py-2">
                                            <i class="fa-solid fa-location-dot me-1"></i> Find Study Centre
                                        </a>
                                    @endif
                                </div>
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
                                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white" style="border-top: 3px solid #0B3D91 !important;">
                                    <div class="card-body p-4">
                                        <span class="bsn-circle-icon blue mb-3" style="width:40px; height:40px; font-size:0.95rem;">1</span>
                                        <h3 class="h6 fw-bold mb-1 text-dark">Submit Application</h3>
                                        <p class="small text-muted mb-0">Receive your unique Application Number (e.g., <span class="font-monospace">APP-2026-XXXX</span>) upon submission.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white" style="border-top: 3px solid #FF8A00 !important;">
                                    <div class="card-body p-4">
                                        <span class="bsn-circle-icon orange mb-3" style="width:40px; height:40px; font-size:0.95rem;">2</span>
                                        <h3 class="h6 fw-bold mb-1 text-dark">Academy Verification</h3>
                                        <p class="small text-muted mb-0">Your selected study centre verifies your eligibility and uploaded KYC documents.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white" style="border-top: 3px solid #0F9D58 !important;">
                                    <div class="card-body p-4">
                                        <span class="bsn-circle-icon green mb-3" style="width:40px; height:40px; font-size:0.95rem;">3</span>
                                        <h3 class="h6 fw-bold mb-1 text-dark">Roll No. &amp; Login</h3>
                                        <p class="small text-muted mb-0">Once approved, get your official Roll Number and log in to the Student Portal.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
