@extends($layout ?? 'layouts.app')

@section('title', 'Study Smarter with Bharat SkillNova | Free Mock Tests & Guest Portal')
@section('meta_description', 'Prepare for SSC, Banking, Railway, Police, Computer & Spoken English with free mock tests. Continue as Guest without registration or login as Student.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bsn-public.css') }}?v={{ file_exists(public_path('css/bsn-public.css')) ? filemtime(public_path('css/bsn-public.css')) : time() }}">
@endpush

@section('content')
<!-- 1. Hero Section (Reference 3: Study Smarter with Bharat SkillNova) -->
<section class="position-relative text-white py-4 py-lg-5" style="background: linear-gradient(115deg, #07265C 0%, #0B3D91 58%, #0E6D6C 100%); overflow: hidden;">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3 text-wrap text-start lh-base" style="background:rgba(255,138,0,0.2);color:#FFB74D;border:1px solid rgba(255,183,77,0.3);max-width:100%;">
                    <i class="fa-solid fa-graduation-cap me-1"></i> India's Trusted Study Platform for Govt. &amp; Skill Exams
                </span>
                <h1 class="display-6 fw-bold mb-2">
                    Study Smarter with <span style="color:#FF8A00;">Bharat SkillNova</span>
                </h1>
                <p class="text-white-50 mb-3" style="max-width: 560px;">
                    Prepare for SSC, Banking, Railway, Police, Computer, Spoken English and other competitive exams — anytime, anywhere.
                </p>

                <!-- Exam Category Filter Pills -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('study.pdf-library.index') }}" class="badge px-3 py-2 fw-bold text-white text-decoration-none shadow-sm" style="background:#FF8A00;">
                        <i class="fa-solid fa-file-pdf me-1"></i> Study Notes / PDF Library
                    </a>
                    @foreach(['SSC', 'Banking', 'Railway', 'Police', 'Computer', 'Spoken English'] as $cat)
                        <a href="{{ route('mock-tests.index', ['q' => $cat]) }}" class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-3 py-2 fw-normal text-white text-decoration-none">{{ $cat }}</a>
                    @endforeach
                </div>

                <!-- Two Side-by-Side CTA Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ $studentLoginUrl }}"
                       class="btn bsn-btn-franchise-pill px-4 py-2.5 text-decoration-none text-start d-inline-flex align-items-center gap-3 shadow-sm">
                        <span class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </span>
                        <span>
                            <span class="d-block fw-bold lh-sm">Student Login</span>
                            <span class="d-block fw-normal" style="font-size:11px;opacity:0.9;">For registered students</span>
                        </span>
                    </a>
                    <a href="#freeMockTestsSection"
                       class="btn btn-light px-4 py-2.5 fw-bold text-decoration-none text-start d-inline-flex align-items-center gap-3 shadow-sm"
                       style="border-radius:8px;border:2px solid #0F9D58;color:#0F9D58;">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(15,157,88,0.12);">
                            <i class="fa-solid fa-circle-play"></i>
                        </span>
                        <span>
                            <span class="d-block fw-bold lh-sm">Continue as Guest</span>
                            <span class="d-block fw-normal text-muted" style="font-size:11px;">No registration &bull; Free tests</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-white text-dark rounded-4 overflow-hidden shadow-lg border border-white border-opacity-25">
                    <img src="{{ asset('images/bsn/hero-study-portal.webp') }}"
                         alt="Study Smarter with Bharat SkillNova"
                         class="w-100 d-block"
                         style="height: 220px; object-fit: cover; object-position: 60% 20%;">
                    <div class="bsn-tricolour-wave" style="height: 3px;"></div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold">All India Rank</span>
                            <span class="bsn-accent-script" style="font-size:0.95rem;color:#0B3D91;">Better Skills Brighter Future</span>
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light border">
                                    <div class="h6 fw-bold mb-0" style="color:#0B3D91;">{{ number_format($stats['courses_count'] ?? 0) }}</div>
                                    <small class="text-muted" style="font-size:11px;">Courses</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light border">
                                    <div class="h6 fw-bold mb-0" style="color:#0F9D58;">{{ number_format($stats['free_count'] ?? 0) }}</div>
                                    <small class="text-muted" style="font-size:11px;">Free Tests</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light border">
                                    <div class="h6 fw-bold mb-0" style="color:#FF8A00;">{{ number_format($stats['students_count'] ?? 0) }}</div>
                                    <small class="text-muted" style="font-size:11px;">Students</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Student Registration Status Banner (Registered vs Not Registered) -->
<section class="border-bottom py-3" style="background: {{ !empty($isRegistered) ? '#ECFDF5' : '#FFFBEB' }};">
    <div class="container">
        @if(!empty($isRegistered) && $student)
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                    <span class="badge bg-success px-3 py-2 rounded-pill fw-bold">
                        <i class="fa-solid fa-circle-check me-1"></i> STATUS: REGISTERED
                    </span>
                    <div class="small">
                        <strong class="text-dark">{{ $student->full_name }}</strong>
                        <span class="text-muted mx-1">&bull;</span>
                        <span class="font-monospace text-primary fw-semibold">{{ $student->roll_no ?? $student->registration_no }}</span>
                        @if($student->centre)
                            <span class="text-muted mx-1">&bull;</span>
                            <span class="text-muted">{{ $student->centre->centre_name }}</span>
                        @endif
                        @if($student->admissions->first()?->course)
                            <span class="text-muted mx-1">&bull;</span>
                            <span class="badge bg-primary-subtle text-primary">{{ $student->admissions->first()->course->course_name }}</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                    <span class="small text-success fw-semibold">
                        <i class="fa-solid fa-unlock-keyhole me-1"></i> Full Access Unlocked
                    </span>
                    <a href="{{ config('bharatskillnova.destinations.student_dashboard') ?: route('student.dashboard') }}" class="btn btn-sm btn-success fw-semibold text-nowrap" style="background:#0F9D58;border-color:#0F9D58;border-radius:6px;">
                        <i class="fa-solid fa-gauge-high me-1"></i> My Student Portal &rarr;
                    </a>
                </div>
            </div>
        @else
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold flex-shrink-0">
                        <i class="fa-solid fa-user-clock me-1"></i> STATUS: NOT REGISTERED (GUEST)
                    </span>
                    <span class="small text-secondary">
                        Guest mode active: Free Mock Tests, Daily Quiz &amp; Rank are open. <strong>Registered Student Login</strong> unlocks Study Notes, Video Classes &amp; Enrolled Material.
                    </span>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    <a href="{{ $studentLoginUrl }}" class="btn btn-sm btn-primary fw-semibold text-nowrap" style="background:#0B3D91;border-color:#0B3D91;border-radius:6px;">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Student Login
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- 2. Everything You Need to Succeed (12-Feature Grid - Reference 3) -->
<section class="py-5" style="background:#F8FAFC;">
    <div class="container">
        <div class="mb-4">
            <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">Everything You Need to Succeed</h2>
            <p class="text-muted small mb-0">Free &amp; premium tools to prepare smarter — all in one place.</p>
        </div>

        <div class="row g-3 mb-5">
            @php
                $studyFeatures = [
                    ['Mock Test', 'Real exam pattern with timer & analysis', 'fa-clipboard-check', 'blue', '#freeMockTestsSection', true],
                    ['Live Exam Test', 'Appear in live tests & compete live', 'fa-bolt', 'orange', '#freeMockTestsSection', true],
                    ['Previous Year Papers', 'Solved papers & practice sets', 'fa-file-lines', 'purple', '#freeMockTestsSection', true],
                    ['Chapter-wise Test', 'Topic-wise practice for mastery', 'fa-layer-group', 'green', '#freeMockTestsSection', true],
                    ['Daily Quiz', 'Quick practice quiz every day', 'fa-circle-question', 'blue', '#freeMockTestsSection', true],
                    ['Current Affairs', 'Daily, weekly & monthly updates', 'fa-newspaper', 'orange', route('news'), true],
                    ['Study Notes PDF', 'View crisp notes & PDFs online', 'fa-file-pdf', 'green', route('study.pdf-library.index'), true],
                    ['Video Classes', 'Recorded & live classes', 'fa-video', 'purple', !empty($isRegistered) ? route('student.course') : $studentLoginUrl, false],
                    ['Doubt Support', 'Ask doubts, get quick answers', 'fa-comments', 'orange', !empty($isRegistered) ? route('student.support') : $studentLoginUrl, false],
                    ['Result & Rank', 'Instant result with rank', 'fa-trophy', 'blue', '#leaderboardSection', true],
                    ['Certificate', 'Get certificate after completion', 'fa-award', 'green', $verifyPortalUrl, true],
                    ['Fee & Enrolled Material', 'View fees & enrolled course material', 'fa-indian-rupee-sign', 'purple', !empty($isRegistered) ? route('student.fees') : $studentLoginUrl, false],
                ];
            @endphp
            @foreach($studyFeatures as [$title, $desc, $icon, $color, $url, $guestAllowed])
                <div class="col-6 col-md-4 col-lg-2">
                    @if($guestAllowed || !empty($isRegistered))
                        <a href="{{ $url }}" class="bsn-feature-card flex-column align-items-start text-start p-3 h-100">
                    @else
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#guestUnlockModal" class="bsn-feature-card flex-column align-items-start text-start p-3 h-100">
                    @endif
                        <div class="d-flex justify-content-between align-items-start w-100 mb-2">
                            <span class="bsn-circle-icon {{ $color }}" style="width:38px;height:38px;font-size:0.95rem;"><i class="fa-solid {{ $icon }}"></i></span>
                            @if(!$guestAllowed && !empty($isRegistered))
                                <span class="badge bg-success-subtle text-success" style="font-size: 9px;">Unlocked</span>
                            @elseif(!$guestAllowed)
                                <span class="badge bg-warning-subtle text-dark" style="font-size: 9px;"><i class="fa-solid fa-lock me-1"></i>Registered</span>
                            @endif
                        </div>
                        <div>
                            <div class="fw-bold small mb-1 text-dark">{{ $title }}</div>
                            <div class="text-muted" style="font-size:11px;line-height:1.35;">{{ $desc }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- 3. Free Mock Tests + Top Students Leaderboard (Reference 3) -->
        <div class="row g-4">
            <div class="col-lg-8" id="freeMockTestsSection">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
                    <div>
                        <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">
                            Free &amp; Featured Mock Tests <span class="badge bg-success ms-1 align-middle" style="font-size:0.68rem;">GUEST READY</span>
                        </h2>
                        <p class="text-muted small mb-0">Start now — no registration, OTP, or password required for free tests.</p>
                    </div>
                    <form method="GET" action="{{ route('mock-tests.index') }}" class="input-group input-group-sm" style="max-width: 280px;">
                        <input type="search" name="q" value="{{ $search ?? '' }}" class="form-control rounded-start-pill px-3" placeholder="Search mock tests...">
                        <button class="btn btn-primary rounded-end-pill px-3" style="background:#0B3D91;border-color:#0B3D91;" type="submit">Search</button>
                    </form>
                </div>

                <!-- Unified Study Portal Navigation Tabs (Default: All Students for Reg or Guests) -->
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('mock-tests.index', array_filter(['q' => $search])) }}"
                       class="btn btn-sm rounded-pill px-3 {{ ($tab ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-secondary bg-white' }}"
                       style="{{ ($tab ?? 'all') === 'all' ? 'background:#0B3D91;border-color:#0B3D91;' : '' }}">
                        <i class="fa-solid fa-users me-1"></i> All Students (Reg or Guest)
                    </a>
                    <a href="#studyNotesSection"
                       class="btn btn-sm rounded-pill px-3 btn-outline-success bg-white">
                        <i class="fa-solid fa-file-lines me-1"></i> Study Materials (Free / Paid)
                    </a>
                    <a href="{{ route('mock-tests.index', array_filter(['tab' => 'free', 'q' => $search])) }}"
                       class="btn btn-sm rounded-pill px-3 {{ ($tab ?? 'all') === 'free' ? 'btn-success' : 'btn-outline-secondary bg-white' }}">
                        <i class="fa-solid fa-stopwatch-20 me-1"></i> Free Mock Tests ({{ $stats['free_count'] ?? 0 }})
                    </a>
                    <a href="{{ route('mock-tests.index', array_filter(['tab' => 'paid', 'q' => $search])) }}"
                       class="btn btn-sm rounded-pill px-3 {{ ($tab ?? 'all') === 'paid' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary bg-white' }}">
                        <i class="fa-solid fa-lock me-1"></i> Enrolled Tests ({{ $stats['paid_count'] ?? 0 }})
                    </a>
                    <a href="#leaderboardSection"
                       class="btn btn-sm rounded-pill px-3 btn-outline-secondary bg-white">
                        <i class="fa-solid fa-trophy me-1 text-warning"></i> Learning Resources &amp; Rank
                    </a>
                </div>

                <div class="row g-3">
                    @forelse($mockTests as $test)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden" style="border-top: 3px solid {{ ($test->price ?? 0) > 0 ? '#0B3D91' : '#0F9D58' }} !important;">
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge rounded-pill {{ ($test->price ?? 0) > 0 ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}">
                                            {{ ($test->price ?? 0) > 0 ? 'ENROLLED' : 'FREE' }}
                                        </span>
                                        <span class="small text-muted fw-medium">{{ $test->category ?: ($test->course->short_name ?? 'General') }}</span>
                                    </div>
                                    <h3 class="h6 fw-bold mb-2 text-dark">{{ $test->title }}</h3>
                                    <div class="d-flex flex-wrap gap-2 small text-muted mb-3 flex-grow-1">
                                        <span class="bg-light px-2 py-1 rounded-2 border"><i class="fa-regular fa-circle-question me-1 text-primary"></i>{{ $test->questions_count ?? $test->total_questions ?? 0 }} Qs</span>
                                        <span class="bg-light px-2 py-1 rounded-2 border"><i class="fa-regular fa-clock me-1 text-warning"></i>{{ $test->duration_minutes ?? 60 }} Mins</span>
                                        <span class="bg-light px-2 py-1 rounded-2 border"><i class="fa-solid fa-star me-1 text-success"></i>{{ $test->total_marks ?? 100 }} Marks</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <span class="small text-muted"><i class="fa-solid fa-users me-1"></i>{{ number_format((int)($test->attempts_count ?? 0)) }} attempted</span>
                                        @if(($test->price ?? 0) <= 0)
                                            <form action="{{ route('mock-tests.guest-start', $test) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm bsn-btn-franchise-pill px-3">Start Test &rarr;</button>
                                            </form>
                                        @elseif(!empty($isRegistered) || in_array($test->id, $purchasedTestIds ?? []))
                                            <a href="{{ route('mock-tests.show', $test) }}" class="btn btn-sm bsn-btn-primary-pill px-3">View Test &rarr;</a>
                                        @else
                                            <button type="button" data-bs-toggle="modal" data-bs-target="#guestUnlockModal" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="fa-solid fa-lock me-1"></i> Unlock Test
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white rounded-4 p-5 text-center border">
                                <i class="fa-solid fa-clipboard-question fa-2x text-muted mb-2"></i>
                                <div class="fw-semibold">No mock tests published in this filter yet.</div>
                                <p class="small text-muted mb-0">Try another filter or check back soon.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Top Students Leaderboard (Reference 3) -->
            <div class="col-lg-4" id="leaderboardSection">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header border-0 py-3 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(105deg, #0B3D91 0%, #1456c4 100%);">
                        <div>
                            <h3 class="h6 fw-bold mb-0"><i class="fa-solid fa-trophy text-warning me-2"></i>Top Students</h3>
                            <small class="text-white-50">Verified Leaderboard</small>
                        </div>
                        <span class="badge bg-white bg-opacity-15 rounded-pill px-2 py-1" style="font-size:10px;">Live Rank</span>
                    </div>
                    <div class="card-body p-3">
                        @forelse($leaderboard as $idx => $attempt)
                            <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <span class="badge rounded-circle {{ $idx === 0 ? 'bg-warning text-dark' : ($idx === 1 ? 'bg-secondary-subtle text-dark' : 'bg-light text-dark border') }} d-grid flex-shrink-0" style="width:28px;height:28px;place-items:center;">{{ $idx + 1 }}</span>
                                @php
                                    $rawName = trim((string) ($attempt->student->full_name ?? $attempt->customer_name ?? ''));
                                    $parts = preg_split('/\s+/', $rawName, -1, PREG_SPLIT_NO_EMPTY);
                                    if (!empty($parts)) {
                                        $aliasName = count($parts) > 1
                                            ? $parts[0] . ' ' . strtoupper(substr(end($parts), 0, 1)) . '.'
                                            : $parts[0];
                                    } else {
                                        $aliasName = 'Learner #' . $attempt->id;
                                    }
                                @endphp
                                <div class="flex-grow-1 min-w-0">
                                    <div class="small fw-bold text-truncate text-dark">{{ $aliasName }}</div>
                                    <div class="text-muted text-truncate" style="font-size:11px;">{{ $attempt->mockTest->title ?? 'Mock Test' }}</div>
                                </div>
                                <span class="badge bg-success-subtle text-success fw-bold px-2 py-1">{{ number_format((float)$attempt->score, 0) }} pts</span>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-4">No completed test scores recorded yet. Attempt a free test to rank!</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- 3.5 Study Notes / PDF Library (Google Drive PDF Viewer) - Always Visible -->
        <div class="mt-5" id="pdfLibrarySection">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="p-4 text-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: linear-gradient(115deg, #0B3D91 0%, #07265C 100%); border-bottom: 4px solid #FF8A00;">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:#FF8A00; color:#fff;">
                                <i class="fa-brands fa-google-drive me-1"></i> Google Drive PDF Viewer
                            </span>
                            @if(!empty($isRegistered))
                                @if(!empty($isFeePaid))
                                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:#0F9D58; color:#fff;">
                                        <i class="fa-solid fa-circle-check me-1"></i> Fee Paid
                                    </span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">
                                        <i class="fa-solid fa-lock me-1"></i> Fee Pending / Due
                                    </span>
                                @endif
                            @else
                                <span class="badge bg-light text-dark rounded-pill px-3 py-1 fw-semibold">
                                    <i class="fa-solid fa-lock text-warning me-1"></i> Registered Students Only
                                </span>
                            @endif
                        </div>
                        <h2 class="h4 fw-bold mb-1" style="font-family:'Poppins',sans-serif;">
                            Study Notes / <span style="color:#FF8A00;">PDF Library</span>
                        </h2>
                        <p class="small text-white-50 mb-0">
                            Protected in-portal PDF viewer with Date of Birth (<strong>DD-MM-YYYY</strong>) password &amp; watermark. No download required.
                        </p>
                    </div>
                    <a href="{{ route('study.pdf-library.index') }}" class="btn btn-lg fw-bold text-white rounded-3 px-4 shadow-sm" style="background:#FF8A00;">
                        <i class="fa-solid fa-book-open-reader me-2"></i> Open PDF Library &rarr;
                    </a>
                </div>

                <div class="p-4">
                    @if(!empty($studyPdfs) && $studyPdfs->isNotEmpty())
                        <div class="row g-3">
                            @foreach($studyPdfs as $pdf)
                                @php
                                    $cardGuest = $pdf->isGuestAccessible();
                                    $cardPaid = (float) $pdf->price > 0;
                                    $cardHref = $cardGuest ? route('study.pdf-library.view', $pdf->id) : route('study.pdf-library.index');
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <a href="{{ $cardHref }}" class="text-decoration-none">
                                        <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3 bg-light-subtle" style="transition:all .15s;">
                                            <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold" style="width:42px;height:48px;background:#dc2626;font-size:0.65rem;">
                                                <div class="text-center lh-1"><i class="fa-solid fa-file-pdf fs-6 d-block mb-1"></i>PDF</div>
                                            </div>
                                            <div class="min-w-0 flex-grow-1">
                                                <div class="fw-bold text-dark small text-truncate">{{ $pdf->title }}</div>
                                                <div class="text-muted text-truncate" style="font-size:0.72rem;">
                                                    {{ $pdf->course?->course_name ?? 'All Courses' }}
                                                    @if($pdf->subject_name) &bull; {{ $pdf->subject_name }} @endif
                                                </div>
                                                @if($cardGuest)
                                                    <span class="badge rounded-pill mt-1 text-white" style="font-size:0.66rem; background:#0F9D58;">
                                                        <i class="fa-solid fa-eye me-1"></i> GUEST FREE (View Only)
                                                    </span>
                                                @elseif($cardPaid)
                                                    <span class="badge rounded-pill mt-1 text-white" style="font-size:0.66rem; background:#0B3D91;">
                                                        <i class="fa-solid fa-lock me-1"></i> PAID ₹{{ number_format((float) $pdf->price, 0) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-dark rounded-pill mt-1" style="font-size:0.66rem;">
                                                        <i class="fa-solid fa-lock text-warning me-1"></i> DOB Locked
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3 text-muted small">
                            <i class="fa-solid fa-file-pdf fa-2x opacity-25 mb-2 d-block"></i>
                            Course-wise, subject-wise, and chapter-wise PDFs will appear here as soon as Head Office adds them from <strong>Admin &rarr; PDF Library (Drive)</strong>.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4. Free & Registered Study Notes Section -->
        @if(!empty($studyNotes) && $studyNotes->isNotEmpty())
        <div class="mt-5" id="studyNotesSection">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h2 class="h4 fw-bold mb-0" style="color:#0B3D91;">
                        <i class="fa-solid fa-file-lines text-success me-2"></i>Study Notes &amp; Material
                    </h2>
                    <p class="text-muted small mb-0">Free Notes are open for Guests; Registered-only notes require Student Login.</p>
                </div>
            </div>
            <div class="row g-3">
                @foreach($studyNotes as $note)
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden" style="border-top: 3px solid {{ $note->is_free ? '#0F9D58' : '#FF8A00' }} !important;">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill {{ $note->is_free ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                                        {{ $note->is_free ? 'FREE' : 'REGISTERED ONLY' }}
                                    </span>
                                    <span class="small text-muted fw-medium">{{ $note->category ?: ($note->course->short_name ?? 'Study Note') }}</span>
                                </div>
                                <h3 class="h6 fw-bold mb-2 text-dark">{{ $note->title }}</h3>
                                <p class="small text-muted mb-3 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                    {{ $note->description ?? 'View-only study notes & practice material.' }}
                                </p>
                                @if($note->is_free || !empty($isRegistered))
                                    <a href="{{ route('study.notes.download', $note) }}" class="btn btn-sm btn-outline-success rounded-pill w-100 fw-semibold">
                                        <i class="fa-solid fa-eye me-1"></i> View in Portal (No Download)
                                    </a>
                                @else
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#guestUnlockModal" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                                        <i class="fa-solid fa-lock me-1"></i> Login to Access
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Guest Restriction Modal ("Please Register / Login to Access This Content") -->
<div class="modal fade" id="guestUnlockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color:#0B3D91;"><i class="fa-solid fa-lock me-2 text-warning"></i>Please Register / Login to Access This Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    Guest users can attempt Free Mock Tests and view Free Notes online without login.
                    This content is reserved for Registered Students. Please Register or Login to unlock full access.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ $studentLoginUrl }}" class="btn bsn-btn-primary-pill">Login (Registered Student)</a>
                    <a href="{{ route('franchise.search') }}" class="btn bsn-btn-login-pill">Contact Authorized Study Centre</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
