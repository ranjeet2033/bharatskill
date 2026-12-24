@extends('layouts.app')

@section('title', 'BHARAT SKILLNOVA — Empowering Academies. Connecting Students. Building Skills.')

@section('content')
    <!-- 1. Hero Section (Reference 2: Left 3-line headline + CTAs, Right Student Portrait + Tricolour Curves) -->
    <section class="bsn-hero position-relative py-4 py-lg-5" style="background: linear-gradient(105deg, #f3f7ff 0%, #f8fbff 48%, #eaf2ff 100%); overflow: hidden;">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 py-lg-3 text-center text-lg-start">
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 mb-md-3 fw-semibold rounded-2"
                          style="background: rgba(11,61,145,0.08); color:#0B3D91; font-size: 0.76rem; border: 1px solid rgba(11,61,145,0.14);">
                        <i class="fa-solid fa-sparkles text-warning"></i> Skill Development &bull; Education &bull; Digital Platform
                    </span>
                    <h1 class="display-5 fw-bold mb-2 mb-md-3 bsn-hero-headline" style="line-height: 1.15;">
                        <span style="color:#0B3D91;">Empowering Academies.</span><br>
                        <span style="color:#FF8A00;">Connecting Students.</span><br>
                        <span style="color:#0F9D58;">Building Skills.</span>
                    </h1>
                    <p class="lead text-muted mb-3 mb-md-4 mx-auto mx-lg-0" style="font-size: 1.02rem; max-width: 500px;">
                        One smart platform for academy management, student learning and certificate records.
                    </p>
                    <div class="d-grid d-sm-flex justify-content-lg-start justify-content-center flex-wrap gap-2 gap-sm-3 mb-3">
                        <a href="{{ route('courses.index') }}" class="btn bsn-btn-primary-pill px-4 py-2.5 text-decoration-none">
                            Explore Courses <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-login-pill px-4 py-2.5 text-decoration-none">
                            <i class="fa-solid fa-store me-1"></i> Become a Franchise Partner
                        </a>
                    </div>
                    <div class="row g-2 text-center text-lg-start pt-1 mx-auto mx-lg-0" style="max-width: 460px;">
                        <div class="col-4">
                            <div class="bg-white border rounded-2 px-2 py-2 shadow-sm h-100">
                                <div class="fw-bold lh-1 mb-1" style="color:#0B3D91; font-size: 1.05rem;">{{ number_format($stats['franchises'] ?? 0) }}</div>
                                <div class="text-muted fw-medium" style="font-size: 0.7rem; line-height: 1.2;">Active Academies</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border rounded-2 px-2 py-2 shadow-sm h-100">
                                <div class="fw-bold lh-1 mb-1" style="color:#0F9D58; font-size: 1.05rem;">{{ number_format($stats['students'] ?? 0) }}</div>
                                <div class="text-muted fw-medium" style="font-size: 0.7rem; line-height: 1.2;">Enrolled Students</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border rounded-2 px-2 py-2 shadow-sm h-100">
                                <div class="fw-bold lh-1 mb-1" style="color:#FF8A00; font-size: 1.05rem;">{{ number_format($stats['courses'] ?? 0) }}</div>
                                <div class="text-muted fw-medium" style="font-size: 0.7rem; line-height: 1.2;">Certified Courses</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 position-relative">
                    <div class="position-relative rounded-4 overflow-hidden shadow-sm bg-white" style="border: 1px solid #e2e8f0;">
                        @if(isset($banners) && $banners->isNotEmpty())
                            <div id="bsnHomeHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
                                <div class="carousel-inner">
                                    @foreach($banners as $idx => $banner)
                                        @php
                                            $bannerImg = $banner->image_url ?? asset($banner->image_path);
                                        @endphp
                                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                            @if(!empty($banner->link_url))
                                                <a href="{{ $banner->link_url }}" target="{{ $banner->link_target ?? '_self' }}" class="d-block">
                                            @endif
                                            <img src="{{ $bannerImg }}"
                                                 alt="{{ $banner->title ?? 'Bharat SkillNova Banner' }}"
                                                 class="w-100 d-block bsn-hero-img"
                                                 style="height: 360px; object-fit: cover; object-position: center;">
                                            @if(!empty($banner->title) || !empty($banner->subtitle))
                                                <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(0deg, rgba(11,61,145,0.85) 0%, rgba(11,61,145,0) 100%);">
                                                    @if(!empty($banner->title))
                                                        <div class="fw-bold small">{{ $banner->title }}</div>
                                                    @endif
                                                    @if(!empty($banner->subtitle))
                                                        <div class="opacity-90" style="font-size: 0.75rem;">{{ $banner->subtitle }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                            @if(!empty($banner->link_url))
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @if($banners->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#bsnHomeHeroCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#bsnHomeHeroCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                @endif
                            </div>
                        @else
                            <img src="{{ asset('images/bsn/hero-home.webp') }}"
                                 alt="Bharat SkillNova Student"
                                 class="w-100 d-block bsn-hero-img"
                                 style="height: 360px; object-fit: cover; object-position: 70% top;">
                        @endif
                        <!-- Handwritten Tagline Overlay (HTML/CSS, not baked into photo) -->
                        <div class="position-absolute top-0 end-0 m-3 px-3 py-1.5 rounded-3 bg-white bg-opacity-90 shadow-sm d-none d-sm-block" style="z-index: 3;">
                            <span class="bsn-accent-script fw-semibold" style="font-size: 1rem; color:#0B3D91;">Skills Create Better Tomorrow</span>
                        </div>
                        <div class="bsn-tricolour-wave"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 1B. Study & Mock Test Portal Highlight Banner (Updated Developer Instructions) -->
    <section class="py-3 py-lg-4 position-relative" style="z-index: 3;">
        <div class="container">
            <div class="rounded-4 p-3 p-md-4 text-white position-relative overflow-hidden"
                 style="background: linear-gradient(100deg, #062152 0%, #0B3D91 42%, #0C756D 74%, #0F9D58 100%); box-shadow: 0 14px 32px rgba(11, 61, 145, 0.22); border: 1px solid rgba(255,255,255,0.14);">
                <!-- Subtle Decorative Glow -->
                <div class="position-absolute top-0 start-50 translate-middle-x rounded-circle pointer-events-none"
                     style="width: 340px; height: 220px; background: radial-gradient(circle, rgba(255,138,0,0.22) 0%, rgba(255,138,0,0) 70%); pointer-events: none;"></div>

                <div class="row align-items-center g-3 g-lg-4 position-relative" style="z-index: 2;">
                    <!-- Left Side: Icon + Heading + Subheading -->
                    <div class="col-12 col-lg-5">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 64px; height: 64px; background: linear-gradient(145deg, rgba(255,255,255,0.22), rgba(255,255,255,0.08)); border: 1.5px solid rgba(255,255,255,0.38); box-shadow: 0 6px 16px rgba(0,0,0,0.15);">
                                <i class="fa-solid fa-clipboard-list fs-2 text-white"></i>
                            </div>
                            <div>
                                <h2 class="h4 fw-bold mb-1 lh-sm text-white">
                                    Study &amp; Mock Test Portal<br>
                                    <span style="color:#FF8A00;">For All Students</span>
                                </h2>
                                <p class="mb-0 text-white-50" style="font-size: 0.78rem; line-height: 1.35;">
                                    India's Trusted Study Platform for Govt. &amp; Skill Exams &mdash; <strong class="text-white">Study Smarter with us</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Middle Content: 4 Features with Icons (2x2 on Mobile, 4-col on Desktop) -->
                    <div class="col-12 col-lg-5">
                        <div class="row row-cols-2 row-cols-sm-4 g-2 text-center">
                            <div class="col">
                                <div class="p-2 rounded-3 h-100" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                         style="width: 38px; height: 38px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                                        <i class="fa-solid fa-clipboard-check text-white" style="font-size: 0.95rem;"></i>
                                    </div>
                                    <div class="fw-bold text-white" style="font-size: 0.78rem;">Mock Tests</div>
                                    <div class="text-white-50" style="font-size: 0.66rem;">Practice Tests</div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="p-2 rounded-3 h-100" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                         style="width: 38px; height: 38px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                                        <i class="fa-solid fa-file-lines text-white" style="font-size: 0.95rem;"></i>
                                    </div>
                                    <div class="fw-bold text-white" style="font-size: 0.78rem;">Free Notes</div>
                                    <div class="text-white-50" style="font-size: 0.66rem;">Study Material</div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="p-2 rounded-3 h-100" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                         style="width: 38px; height: 38px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                                        <i class="fa-solid fa-landmark text-white" style="font-size: 0.95rem;"></i>
                                    </div>
                                    <div class="fw-bold text-white" style="font-size: 0.78rem;">Govt. Exams</div>
                                    <div class="text-white-50" style="font-size: 0.66rem;">SSC &bull; Banking &bull; Railways</div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="p-2 rounded-3 h-100" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                         style="width: 38px; height: 38px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                                        <i class="fa-solid fa-user-plus text-white" style="font-size: 0.95rem;"></i>
                                    </div>
                                    <div class="fw-bold text-white" style="font-size: 0.78rem;">Free Guest Access</div>
                                    <div class="text-white-50" style="font-size: 0.66rem;">Start Instantly</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Big Orange Click Now Button + No Login Needed -->
                    <div class="col-12 col-lg-2 text-center">
                        <a href="{{ config('bharatskillnova.destinations.study', route('mock-tests.index')) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn w-100 fw-bold rounded-pill py-2.5 px-3 d-inline-flex align-items-center justify-content-center gap-2 text-decoration-none shadow"
                           style="background: linear-gradient(180deg, #FFB32C 0%, #FF8A00 100%); color: #07214A; border: 2px solid rgba(255,255,255,0.35); font-size: 0.98rem;">
                            <span>Click Now</span>
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; color: #07214A;">
                                <i class="fa-solid fa-arrow-right" style="font-size: 0.75rem;"></i>
                            </span>
                        </a>
                        <div class="mt-2 fw-medium" style="font-size: 0.73rem; color: #e2e8f0;">
                            &rarr; No Login Needed
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Four Core Platform Cards (Reference 2) -->
    <section class="pt-2 pb-4" style="position: relative; z-index: 3;">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <a href="{{ route('login') }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon blue"><i class="fa-solid fa-building-columns"></i></span>
                        <div>
                            <h2 class="h6 fw-bold mb-1">Academy Management Panel</h2>
                            <p class="small text-muted mb-2">Manage admissions, students, batches, fees and reports.</p>
                            <span class="small fw-semibold" style="color:#0B3D91;">&rarr;</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer" class="bsn-feature-card">
                        <span class="bsn-circle-icon green"><i class="fa-solid fa-user-graduate"></i></span>
                        <div>
                            <h2 class="h6 fw-bold mb-1">Student Portal</h2>
                            <p class="small text-muted mb-2">Access courses, learning resources and academic progress.</p>
                            <span class="small fw-semibold" style="color:#0F9D58;">&rarr;</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ config('bharatskillnova.destinations.study', route('study.index')) }}" target="_blank" rel="noopener noreferrer" class="bsn-feature-card">
                        <span class="bsn-circle-icon orange"><i class="fa-solid fa-file-pen"></i></span>
                        <div>
                            <h2 class="h6 fw-bold mb-1">Online Exams &amp; Results</h2>
                            <p class="small text-muted mb-2">Conduct exams, manage results and track performance.</p>
                            <span class="small fw-semibold" style="color:#FF8A00;">&rarr;</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('verify.certificate') }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon purple"><i class="fa-solid fa-award"></i></span>
                        <div>
                            <h2 class="h6 fw-bold mb-1">Certificate Management</h2>
                            <p class="small text-muted mb-2">Generate and verify certificates with unique IDs.</p>
                            <span class="small fw-semibold" style="color:#6746b8;">&rarr;</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Explore Popular Course Categories (Reference 2) -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
                <div>
                    <div class="small fw-bold text-uppercase" style="color:#0B3D91; letter-spacing: 0.08em;">Our Courses</div>
                    <h2 class="h3 fw-bold mb-1" style="color:#0B3D91;">Explore Popular Course Categories</h2>
                    <p class="text-muted small mb-0">Build your skills with industry-relevant and career-focused courses.</p>
                </div>
                <a href="{{ route('courses.index') }}" class="small fw-semibold text-decoration-none" style="color:#0B3D91;">
                    View All Courses <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <a href="{{ route('courses.index', ['category' => 'Computer & IT']) }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon blue"><i class="fa-solid fa-laptop-code"></i></span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Computer &amp; IT</h3>
                            <p class="small text-muted mb-0">Programming, Web Design, DCA, ADCA and more</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('courses.index', ['category' => 'Accounting']) }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon green"><i class="fa-solid fa-chart-line"></i></span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Accounting &amp; Finance</h3>
                            <p class="small text-muted mb-0">Tally, GST, Financial Accounting, Banking and more</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('courses.index', ['category' => 'Digital']) }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon orange"><i class="fa-solid fa-bullhorn"></i></span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Digital Skills</h3>
                            <p class="small text-muted mb-0">Graphic Design, Digital Marketing, Office Automation</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <a href="{{ route('courses.index', ['category' => 'Vocational']) }}" class="bsn-feature-card">
                        <span class="bsn-circle-icon purple"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Vocational Courses</h3>
                            <p class="small text-muted mb-0">Beauty &amp; Wellness, Fashion Design, Hardware &amp; Networking</p>
                        </div>
                    </a>
                </div>
            </div>

            @if(isset($featuredCourses) && $featuredCourses->isNotEmpty())
                <div class="row g-3">
                    @foreach($featuredCourses as $idx => $course)
                        @php
                            $hcIcons = [
                                ['fa-laptop-code', '#0B3D91'],
                                ['fa-award', '#0F9D58'],
                                ['fa-chart-line', '#FF8A00'],
                                ['fa-layer-group', '#6746b8'],
                            ];
                            [$hcIcon, $hcColor] = $hcIcons[$idx % count($hcIcons)];
                            $hcSyllabus = strip_tags((string) ($course->syllabus ?? ''));
                            $hcSyllabus = preg_replace('/Semester\s*\d+\s*:\s*/i', '', $hcSyllabus);
                            $hcSyllabus = trim(preg_replace('/\s*[-–]+\s*/', ' • ', $hcSyllabus), " \t\n\r\0\x0B•-");
                            $hcDesc = $hcSyllabus !== ''
                                ? \Illuminate\Support\Str::limit($hcSyllabus, 72)
                                : 'Structured theory, practical lab training & certification.';
                        @endphp
                        <div class="col-6 col-lg-3">
                            <article class="bsn-course-card">
                                <div class="bsn-course-card-header">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="bsn-course-icon-box" style="color: {{ $hcColor }}; width: 34px; height: 34px; font-size: 0.9rem;">
                                            <i class="fa-solid {{ $hcIcon }}"></i>
                                        </span>
                                        <span class="bsn-course-code-badge">{{ $course->short_name ?? $course->course_code ?? 'Course' }}</span>
                                    </div>
                                    <span class="small fw-semibold text-muted text-nowrap" style="font-size: 0.75rem;">
                                        <i class="fa-regular fa-clock text-primary me-1"></i>{{ $course->duration ?? '6 Months' }}
                                    </span>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h4 class="fw-bold mb-2" style="font-size: 0.95rem; line-height: 1.38;">
                                        <a href="{{ route('courses.show', $course->slug) }}" class="text-dark text-decoration-none">
                                            {{ \Illuminate\Support\Str::title(strtolower($course->course_name)) }}
                                        </a>
                                    </h4>
                                    <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">{{ $hcDesc }}</p>
                                    <div class="mt-auto pt-2 border-top d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
                                        <span class="small fw-semibold text-nowrap" style="color:#0F9D58; font-size: 0.76rem;">
                                            <i class="fa-solid fa-circle-check me-1"></i>QR-Verified
                                        </span>
                                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-sm btn-primary py-1 px-2.5 text-nowrap">
                                            Details <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 4. Navy Franchise Strip with Academy Exterior Photo + 3 Steps (Reference 2) -->
    <section class="py-3">
        <div class="container">
            <div class="bsn-franchise-banner p-3 p-lg-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-3">
                        <div class="position-relative rounded-3 overflow-hidden shadow">
                            <img src="{{ asset('images/bsn/franchise-academy-exterior.webp') }}"
                                 alt="Your Academy Exterior"
                                 class="w-100 d-block"
                                 loading="lazy"
                                 style="height: 155px; object-fit: cover; object-position: center center;">
                            <span class="position-absolute top-0 start-0 m-2 badge bg-primary bg-opacity-90">YOUR ACADEMY</span>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="small fw-bold text-uppercase text-warning mb-1">Franchise Opportunity</div>
                        <h2 class="h5 fw-bold text-white mb-2">Grow Your Academy with Digital Support</h2>
                        <p class="small text-white-50 mb-0">Join Bharat SkillNova and get complete digital tools, training and support to manage your academy successfully.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-2.5 g-sm-2">
                            <div class="col-12 col-sm-4">
                                <div class="d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-2 gap-sm-1">
                                    <span class="badge rounded-circle bg-white text-dark fw-bold d-grid flex-shrink-0" style="width:26px;height:26px;place-items:center;">1</span>
                                    <div>
                                        <div class="fw-bold small">Apply</div>
                                        <div class="text-white-50" style="font-size:11px;">Submit interest &amp; basic details.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-2 gap-sm-1">
                                    <span class="badge rounded-circle bg-white text-dark fw-bold d-grid flex-shrink-0" style="width:26px;height:26px;place-items:center;">2</span>
                                    <div>
                                        <div class="fw-bold small">Approval &amp; Setup</div>
                                        <div class="text-white-50" style="font-size:11px;">Verification &amp; platform setup.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-2 gap-sm-1">
                                    <span class="badge rounded-circle bg-white text-dark fw-bold d-grid flex-shrink-0" style="width:26px;height:26px;place-items:center;">3</span>
                                    <div>
                                        <div class="fw-bold small">Start Managing</div>
                                        <div class="text-white-50" style="font-size:11px;">Full panel &amp; operations.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 text-lg-end d-grid d-lg-block">
                        <a href="{{ route('franchise.apply') }}" class="btn bsn-btn-franchise-pill text-decoration-none">
                            Explore Franchise &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Student Quick Access Bar (Reference 2) -->
    <section class="py-4">
        <div class="container">
            <div class="bg-white rounded-4 p-3 p-md-4 shadow-sm border">
                <div class="row align-items-center g-3">
                    <div class="col-lg-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="bsn-circle-icon green" style="width:40px;height:40px;"><i class="fa-solid fa-bolt"></i></span>
                            <div>
                                <div class="fw-bold small" style="color:#0B3D91;">Student Quick Access</div>
                                <div class="text-muted" style="font-size:11.5px;">Everything you need, at your fingertips.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end bsn-quick-access-grid">
                            <a href="{{ config('bharatskillnova.destinations.student', route('student.login')) }}" target="_blank" rel="noopener noreferrer" class="btn btn-light border rounded-3 small fw-semibold"><i class="fa-solid fa-user-graduate text-primary me-1"></i> Student Login &rarr;</a>
                            <a href="{{ route('verify.admission') }}" class="btn btn-light border rounded-3 small fw-semibold"><i class="fa-solid fa-id-card text-success me-1"></i> Admit Card &rarr;</a>
                            <a href="{{ config('bharatskillnova.destinations.study', route('study.index')) }}" target="_blank" rel="noopener noreferrer" class="btn btn-light border rounded-3 small fw-semibold"><i class="fa-solid fa-book-open text-warning me-1"></i> Study Portal &rarr;</a>
                            <a href="{{ route('admission.status') }}" class="btn btn-light border rounded-3 small fw-semibold"><i class="fa-solid fa-chart-column text-purple me-1"></i> Results &amp; Status &rarr;</a>
                            <a href="{{ config('bharatskillnova.destinations.verify', route('verify.certificate')) }}" class="btn btn-light border rounded-3 small fw-semibold"><i class="fa-solid fa-certificate text-success me-1"></i> Certificate Verification &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
