@extends($layout ?? 'layouts.app')

@section('title', 'Study Smarter with Bharat SkillNova | Free Mock Tests & Guest Portal')
@section('meta_description', 'Prepare for SSC, Banking, Railway, Police, Computer & Spoken English with free mock tests. Continue as Guest without registration or login as Student.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bsn-public.css') }}?v={{ file_exists(public_path('css/bsn-public.css')) ? filemtime(public_path('css/bsn-public.css')) : time() }}">
@endpush

@section('content')
<!-- 1. Hero Section (Reference 3: Study Smarter with Bharat SkillNova) -->
<section class="position-relative text-white py-4 py-lg-5" style="background: #0B3D91; overflow: hidden;">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3 text-wrap text-start lh-base" style="background:rgba(255,138,0,0.2);color:#FFB74D;max-width:100%;">
                    <i class="fa-solid fa-graduation-cap me-1"></i> India's Trusted Study Platform for Govt. &amp; Skill Exams
                </span>
                <h1 class="display-6 fw-bold mb-2">
                    Study Smarter with <span style="color:#FF8A00;">Bharat SkillNova</span>
                </h1>
                <p class="text-white-50 mb-3">
                    Prepare for SSC, Banking, Railway, Police, Computer, Spoken English and other competitive exams — anytime, anywhere.
                </p>

                <!-- Exam Category Filter Pills -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach(['SSC', 'Banking', 'Railway', 'Police', 'Computer', 'Spoken English'] as $cat)
                        <a href="{{ route('mock-tests.index', ['q' => $cat]) }}" class="badge bg-white bg-opacity-10 border border-white border-opacity-25 px-3 py-2 fw-normal text-white text-decoration-none">{{ $cat }}</a>
                    @endforeach
                </div>

                <!-- Two Big CTA Buttons (Reference 3) -->
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('mocktest.login') }}" class="btn bsn-btn-franchise-pill px-4 py-2.5 text-decoration-none">
                        <i class="fa-solid fa-user-graduate me-2"></i>Student Login
                        <span class="d-block fw-normal" style="font-size:11px;opacity:0.9;">For registered students</span>
                    </a>
                    <a href="#freeMockTestsSection" class="btn btn-light px-4 py-2.5 fw-bold text-decoration-none" style="border-radius:6px;border:2px solid #0F9D58;color:#0F9D58;">
                        <i class="fa-solid fa-circle-play me-2"></i>Continue as Guest Login
                        <span class="d-block fw-normal text-muted" style="font-size:11px;">No registration needed &bull; Access free tests</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-white text-dark rounded-4 overflow-hidden shadow-lg">
                    <img src="{{ asset('images/bsn/hero-study-portal.webp') }}"
                         alt="Study Smarter with Bharat SkillNova"
                         class="w-100 d-block"
                         style="height: 210px; object-fit: cover; object-position: 62% top;">
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">All India Rank</span>
                            <span class="bsn-accent-script" style="font-size:0.95rem;color:#0B3D91;">Better Skills Brighter Future</span>
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="h6 fw-bold mb-0" style="color:#0B3D91;">{{ number_format($stats['courses_count'] ?? 0) }}</div>
                                    <small class="text-muted" style="font-size:11px;">Courses</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="h6 fw-bold mb-0" style="color:#0F9D58;">{{ number_format($stats['free_count'] ?? 0) }}</div>
                                    <small class="text-muted" style="font-size:11px;">Free Tests</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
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
<section class="bg-white border-bottom py-3">
    <div class="container">
        @if(!empty($isRegistered) && $student)
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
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
                <div class="small text-success fw-semibold">
                    <i class="fa-solid fa-unlock-keyhole me-1"></i> Full Access Unlocked (Study Notes, Videos, Doubt Support &amp; Tests)
                </div>
            </div>
        @else
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                        <i class="fa-solid fa-user-clock me-1"></i> STATUS: NOT REGISTERED (GUEST)
                    </span>
                    <span class="small text-muted">
                        Guest mode active: Free Mock Tests, Daily Quiz &amp; Rank are open. <strong>Registered Student Login</strong> unlocks Study Notes PDF, Video Classes, Doubt Support &amp; Enrolled Material.
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('mocktest.login') }}" class="btn btn-sm btn-primary fw-semibold" style="background:#0B3D91;border-color:#0B3D91;">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Student Login
                    </a>
                    <a href="{{ route('admission.apply') }}" class="btn btn-sm btn-outline-success fw-semibold">
                        Register Now
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- 2. Everything You Need to Succeed (12-Feature Grid - Reference 3) -->
<section class="py-5">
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
                    ['Study Notes PDF', 'Download crisp notes & PDFs', 'fa-file-pdf', 'green', !empty($isRegistered) ? route('student.study-materials') : route('mocktest.login'), false],
                    ['Video Classes', 'Recorded & live classes', 'fa-video', 'purple', !empty($isRegistered) ? route('student.course') : route('mocktest.login'), false],
                    ['Doubt Support', 'Ask doubts, get quick answers', 'fa-comments', 'orange', !empty($isRegistered) ? route('student.support') : route('mocktest.login'), false],
                    ['Result & Rank', 'Instant result with rank', 'fa-trophy', 'blue', '#leaderboardSection', true],
                    ['Certificate', 'Get certificate after completion', 'fa-award', 'green', route('verify.certificate'), true],
                    ['Fee & Enrolled Material', 'View fees & enrolled course material', 'fa-indian-rupee-sign', 'purple', !empty($isRegistered) ? route('student.fees') : route('mocktest.login'), false],
                ];
            @endphp
            @foreach($studyFeatures as [$title, $desc, $icon, $color, $url, $guestAllowed])
                <div class="col-6 col-md-4 col-lg-2">
                    @if($guestAllowed || !empty($isRegistered))
                        <a href="{{ $url }}" class="bsn-feature-card flex-column p-3 position-relative">
                            @if(!$guestAllowed && !empty($isRegistered))
                                <span class="badge bg-success-subtle text-success position-absolute top-0 end-0 m-2" style="font-size: 9px;">Unlocked</span>
                            @endif
                    @else
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#guestUnlockModal" class="bsn-feature-card flex-column p-3 position-relative">
                            <span class="badge bg-warning-subtle text-dark position-absolute top-0 end-0 m-2" style="font-size: 9px;"><i class="fa-solid fa-lock me-1"></i>Registered</span>
                    @endif
                        <span class="bsn-circle-icon {{ $color }}" style="width:40px;height:40px;font-size:1rem;"><i class="fa-solid {{ $icon }}"></i></span>
                        <div>
                            <div class="fw-bold small mb-1">{{ $title }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $desc }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- 3. Free Mock Tests + Top Students Leaderboard (Reference 3) -->
        <div class="row g-4">
            <div class="col-lg-8" id="freeMockTestsSection">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h2 class="h4 fw-bold mb-0" style="color:#0B3D91;">
                            Free &amp; Featured Mock Tests <span class="badge bg-success ms-1" style="font-size:0.7rem;">GUEST READY</span>
                        </h2>
                        <p class="text-muted small mb-0">Start now — no registration, OTP, or password required for free tests.</p>
                    </div>
                    <form method="GET" action="{{ route('mock-tests.index') }}" class="d-flex gap-2">
                        <input type="search" name="q" value="{{ $search ?? '' }}" class="form-control form-control-sm rounded-pill px-3" placeholder="Search mock tests...">
                        <button class="btn btn-sm bsn-btn-primary-pill px-3" type="submit">Search</button>
                    </form>
                </div>

                <div class="row g-3">
                    @forelse($mockTests as $test)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge rounded-pill {{ ($test->price ?? 0) > 0 ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}">
                                            {{ ($test->price ?? 0) > 0 ? 'ENROLLED' : 'FREE' }}
                                        </span>
                                        <span class="small text-muted">{{ $test->course->short_name ?? 'General' }}</span>
                                    </div>
                                    <h3 class="h6 fw-bold mb-2">{{ $test->title }}</h3>
                                    <p class="small text-muted mb-3 flex-grow-1">
                                        {{ $test->questions_count ?? $test->total_questions ?? 0 }} Questions &bull;
                                        {{ $test->duration_minutes ?? 60 }} Mins &bull;
                                        {{ $test->total_marks ?? 100 }} Marks
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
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
                                <div class="fw-semibold">No mock tests published in this database yet.</div>
                                <p class="small text-muted mb-0">Publish a mock test from Admin ERP to see it here.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Top Students Leaderboard (Reference 3) -->
            <div class="col-lg-4" id="leaderboardSection">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 fw-bold mb-0" style="color:#0B3D91;"><i class="fa-solid fa-trophy text-warning me-2"></i>Top Students</h3>
                            <small class="text-muted">Verified Leaderboard</small>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        @forelse($leaderboard as $idx => $attempt)
                            <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <span class="badge rounded-circle {{ $idx === 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }} d-grid" style="width:28px;height:28px;place-items:center;">{{ $idx + 1 }}</span>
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
                                    <div class="small fw-bold text-truncate">{{ $aliasName }}</div>
                                    <div class="text-muted text-truncate" style="font-size:11px;">{{ $attempt->mockTest->title ?? 'Mock Test' }}</div>
                                </div>
                                <span class="small fw-bold" style="color:#0F9D58;">{{ number_format((float)$attempt->score, 0) }} pts</span>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-4">No completed test scores recorded yet. Attempt a free test to rank!</div>
                        @endforelse
                    </div>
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
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body d-flex flex-column p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill {{ $note->is_free ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                                        {{ $note->is_free ? 'FREE' : 'REGISTERED ONLY' }}
                                    </span>
                                    <span class="small text-muted">{{ $note->category ?: ($note->course->short_name ?? 'Study Note') }}</span>
                                </div>
                                <h3 class="h6 fw-bold mb-2">{{ $note->title }}</h3>
                                <p class="small text-muted mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($note->description ?? 'Downloadable study notes & practice material.', 75) }}</p>
                                @if($note->is_free || !empty($isRegistered))
                                    <a href="{{ route('study.notes.download', $note) }}" class="btn btn-sm btn-outline-success rounded-pill w-100 fw-semibold">
                                        <i class="fa-solid fa-download me-1"></i> Open / Download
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
                    Guest users can attempt Free Mock Tests and download Free Notes without login.
                    This content is reserved for Registered Students. Please Register or Login to unlock full access.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('mocktest.login') }}" class="btn bsn-btn-primary-pill">Login (Registered Student)</a>
                    <a href="{{ route('admission.apply') }}" class="btn bsn-btn-login-pill">Register (New Student)</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
