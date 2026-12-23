@extends('layouts.app')

@section('title', 'Public Examination Schedule | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Check upcoming and recently conducted examination schedules, course codes, dates, and total marks across Bharat SkillNova academies.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-calendar-check me-1"></i> Examination Calendar
            </span>
            <h1>Public Examination Schedule</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('verify.certificate') }}">Certificate Verification</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam Schedule</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5" style="background:#F8FAFC;">
        <div class="container">
            <!-- Quick Submenu Navigation -->
            <div class="bsn-subnav-bar">
                <a href="{{ route('verify.certificate') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-certificate text-primary"></i><span>Certificate &amp; Marksheet</span>
                </a>
                <a href="{{ route('verify.student.search') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-id-card text-success"></i><span>Student ID Lookup</span>
                </a>
                <a href="{{ route('exam.guidelines') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-book-open-reader text-info"></i><span>Exam Guidelines</span>
                </a>
                <a href="{{ route('exam.schedule') }}" class="bsn-subnav-link active">
                    <i class="fa-solid fa-calendar-days"></i><span>Exam Schedule</span>
                </a>
            </div>

            <div class="bg-white shadow-sm overflow-hidden mb-4" style="border-radius:12px; border:1px solid #e2e8f0;">
                <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1" style="color:#0B3D91;">Scheduled &amp; Published Examination Cycles</h2>
                        <p class="small text-muted mb-0">Registered students can log in to download batch-specific Admit Cards and check results.</p>
                    </div>
                    <a href="{{ route('student.login') }}" class="btn bsn-btn-franchise-pill px-4 py-2">
                        <i class="fa-solid fa-user-graduate me-1"></i> Student Portal Login
                    </a>
                </div>

                @if($exams->isEmpty())
                    <div class="p-5 text-center">
                        <span class="bsn-circle-icon blue mx-auto mb-3"><i class="fa-solid fa-calendar-xmark"></i></span>
                        <h3 class="h6 fw-bold mb-1">No Examination Cycles Published Yet</h3>
                        <p class="small text-muted mb-3">New examination dates will appear here once scheduled by the Examination Controller. Registered students can check their Student Portal for batch updates.</p>
                        <a href="{{ route('student.login') }}" class="btn bsn-btn-primary-pill px-4 py-2">Go to Student Portal</a>
                    </div>
                @else
                    <!-- Desktop Table -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#f1f5f9;">
                                <tr class="small text-uppercase text-muted" style="letter-spacing:0.04em;">
                                    <th class="ps-4 py-3">Examination Title</th>
                                    <th class="py-3">Course</th>
                                    <th class="py-3">Exam Date</th>
                                    <th class="py-3">Total Marks</th>
                                    <th class="py-3">Status</th>
                                    <th class="pe-4 py-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($exams as $exam)
                                    @php
                                        $statusKey = strtolower((string) ($exam->status ?? 'scheduled'));
                                        $badgeStyle = match($statusKey) {
                                            'published', 'completed' => 'background:#dcfce7; color:#15803d;',
                                            'ongoing', 'active'      => 'background:#fff7ed; color:#c2410c;',
                                            default                  => 'background:#eff6ff; color:#0B3D91;',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark">{{ $exam->exam_title }}</div>
                                            @if(!empty($exam->exam_mode))
                                                <small class="text-muted text-uppercase">{{ $exam->exam_mode }} Mode</small>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <span class="badge bg-light text-dark border font-monospace me-1">{{ $exam->course->course_code ?? 'COURSE' }}</span>
                                            <span class="small text-secondary">{{ \Illuminate\Support\Str::title(strtolower($exam->course->course_name ?? 'Skill Program')) }}</span>
                                        </td>
                                        <td class="py-3 small fw-semibold text-dark">
                                            <i class="fa-regular fa-calendar me-1 text-primary"></i>
                                            {{ $exam->exam_date ? $exam->exam_date->format('d M, Y') : 'To Be Announced' }}
                                        </td>
                                        <td class="py-3 small fw-semibold text-dark">{{ $exam->total_marks ?? '100' }} Marks</td>
                                        <td class="py-3">
                                            <span class="badge px-2.5 py-1 fw-semibold text-uppercase" style="border-radius:6px; font-size:0.72rem; {{ $badgeStyle }}">
                                                {{ strtoupper($exam->status ?? 'Scheduled') }}
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="{{ route('student.login') }}" class="btn btn-sm btn-outline-primary fw-semibold" style="border-radius:6px;">
                                                Admit Card / Portal &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Stacked Cards (No Horizontal Scroll) -->
                    <div class="d-md-none divide-y">
                        @foreach($exams as $exam)
                            @php
                                $statusKey = strtolower((string) ($exam->status ?? 'scheduled'));
                                $badgeStyle = match($statusKey) {
                                    'published', 'completed' => 'background:#dcfce7; color:#15803d;',
                                    'ongoing', 'active'      => 'background:#fff7ed; color:#c2410c;',
                                    default                  => 'background:#eff6ff; color:#0B3D91;',
                                };
                            @endphp
                            <div class="p-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $exam->exam_title }}</div>
                                        <div class="small text-secondary mt-0.5">
                                            <span class="badge bg-light text-dark border font-monospace me-1">{{ $exam->course->course_code ?? 'COURSE' }}</span>
                                            {{ \Illuminate\Support\Str::title(strtolower($exam->course->course_name ?? 'Skill Program')) }}
                                        </div>
                                    </div>
                                    <span class="badge px-2 py-1 fw-semibold text-uppercase flex-shrink-0" style="border-radius:6px; font-size:0.7rem; {{ $badgeStyle }}">
                                        {{ strtoupper($exam->status ?? 'Scheduled') }}
                                    </span>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top small">
                                    <div class="text-muted">
                                        <span class="me-3"><i class="fa-regular fa-calendar me-1 text-primary"></i>{{ $exam->exam_date ? $exam->exam_date->format('d M, Y') : 'TBA' }}</span>
                                        <span><i class="fa-solid fa-award me-1 text-warning"></i>{{ $exam->total_marks ?? '100' }} Marks</span>
                                    </div>
                                    <a href="{{ route('student.login') }}" class="btn btn-sm btn-outline-primary fw-semibold" style="border-radius:6px;">
                                        Admit Card / Portal &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-white p-4 shadow-sm h-100" style="border-radius:12px; border:1px solid #e2e8f0;">
                        <h3 class="h6 fw-bold mb-2" style="color:#0B3D91;"><i class="fa-solid fa-circle-info me-2 text-warning"></i>Important Note for Candidates</h3>
                        <p class="small text-muted mb-0" style="line-height:1.6;">
                            Carry your printed QR-verified Admit Card and Student ID Card to the examination centre, or log in to the Student Portal 15 minutes before scheduled online assessments.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white p-4 shadow-sm h-100 d-flex flex-column justify-content-between" style="border-radius:12px; border:1px solid #e2e8f0;">
                        <div>
                            <h3 class="h6 fw-bold mb-2" style="color:#0F9D58;"><i class="fa-solid fa-circle-play me-2"></i>Practice Before Your Exam</h3>
                            <p class="small text-muted mb-3" style="line-height:1.6;">
                                Take free guest mock tests and daily skill quizzes with instant scorecards—no registration required.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('mock-tests.index') }}" class="btn btn-sm bsn-btn-primary-pill px-3 py-2">Open Guest Study &amp; Mock Tests &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
