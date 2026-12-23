@extends('layouts.app')

@section('title', $course->course_name . ' (' . $course->course_code . ') | BHARAT SKILLNOVA')
@section('meta_description', 'Learn ' . $course->course_name . ' at Bharat SkillNova Development Mission. Duration: ' . $course->duration . '. Eligibility: ' . $course->eligibility . '.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,138,0,0.2);color:#FFB74D;">
                {{ $course->category->name ?? 'Skill Program' }} &bull; {{ $course->course_code }}
            </span>
            <h1 class="display-6">{{ $course->course_name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $course->course_code }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left: Course Summary, Syllabus, Assessment & Certificate -->
                <div class="col-lg-8">
                    <!-- 4-Box Summary Strip -->
                    <div class="row g-2.5 g-md-3 mb-4">
                        <div class="col-6 col-sm-3">
                            <div class="bg-white rounded-4 p-3 shadow-sm border text-center h-100">
                                <div class="text-muted small mb-1">Course Code</div>
                                <div class="fw-bold font-monospace" style="color:#0B3D91;">{{ $course->course_code }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="bg-white rounded-4 p-3 shadow-sm border text-center h-100">
                                <div class="text-muted small mb-1">Duration</div>
                                <div class="fw-bold">{{ $course->duration ?: '—' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="bg-white rounded-4 p-3 shadow-sm border text-center h-100">
                                <div class="text-muted small mb-1">Eligibility</div>
                                <div class="fw-bold">{{ $course->eligibility ?: '—' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="bg-white rounded-4 p-3 shadow-sm border text-center h-100">
                                <div class="text-muted small mb-1">Admission &amp; Fee</div>
                                <div class="fw-bold small" style="color:#0F9D58;">
                                    Via Authorised Academy
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Syllabus & Learning Outcomes -->
                    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4">
                        <h2 class="h5 fw-bold mb-3" style="color:#0B3D91;"><i class="fa-solid fa-list-check me-2"></i>Syllabus &amp; Learning Outcomes</h2>
                        <div class="bg-light p-3 p-md-4 rounded-3 text-secondary small" style="white-space: pre-line; line-height: 1.75;">
                            {{ $course->syllabus ?: 'Detailed module-wise syllabus is provided upon admission by your authorised Bharat SkillNova academy.' }}
                        </div>
                    </div>

                    <!-- Subject Papers & Examination Marks -->
                    @if($course->subjects->isNotEmpty())
                        <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
                            <h2 class="h5 fw-bold mb-1" style="color:#0B3D91;"><i class="fa-solid fa-file-lines me-2"></i>Subject Papers &amp; Assessment Marks</h2>
                            <p class="text-muted small mb-3">Board marks breakdown across theory, practical lab evaluation, and viva.</p>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Code</th>
                                            <th>Subject Name</th>
                                            <th class="text-center">Theory</th>
                                            <th class="text-center">Practical</th>
                                            <th class="text-center">Viva</th>
                                            <th class="text-center">Max</th>
                                            <th class="text-center">Pass</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($course->subjects as $subj)
                                            <tr>
                                                <td><code>{{ $subj->subject_code }}</code></td>
                                                <td class="fw-semibold">{{ $subj->subject_name }}</td>
                                                <td class="text-center">{{ $subj->theory_max }}</td>
                                                <td class="text-center">{{ $subj->practical_max }}</td>
                                                <td class="text-center">{{ $subj->viva_max }}</td>
                                                <td class="text-center fw-bold">{{ $subj->total_max }}</td>
                                                <td class="text-center text-danger">{{ $subj->min_pass_marks }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Assessment & Certificate Issuer -->
                    <div class="bg-white rounded-4 p-4 shadow-sm border border-start border-4" style="border-left-color:#0B3D91 !important;">
                        <h2 class="h6 fw-bold mb-2" style="color:#0B3D91;"><i class="fa-solid fa-award text-warning me-2"></i>Assessment &amp; Certificate Details</h2>
                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <strong class="d-block text-dark">Assessment Mode</strong>
                                <span class="text-muted">Theory + Practical Lab + Online / Offline Examination</span>
                            </div>
                            <div class="col-md-6">
                                <strong class="d-block text-dark">Certificate Issuer</strong>
                                <span class="text-muted">Bharat SkillNova Development Mission (Unique ID &amp; QR Verified)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Enquiry & Apply Card (Below summary on mobile, sticky sidebar on desktop) -->
                <div class="col-lg-4">
                    <div class="bg-white rounded-4 p-4 shadow-lg border sticky-lg-top" style="top: 86px;">
                        <div class="text-center mb-3">
                            <span class="badge rounded-pill px-3 py-1 mb-2" style="background:rgba(15,157,88,0.12);color:#0F9D58;">Admissions Open</span>
                            <h3 class="h5 fw-bold mb-1" style="color:#0B3D91;">Enquire for {{ $course->course_code }}</h3>
                            <p class="small text-muted mb-0">Request batch timings &amp; nearest academy details</p>
                        </div>

                        <form action="{{ route('enquiry.admission.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <input type="hidden" name="subject" value="Admission Enquiry for {{ $course->course_name }} ({{ $course->course_code }})">

                            <div class="mb-2.5">
                                <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            <div class="mb-2.5">
                                <label class="form-label small fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" class="form-control" placeholder="10-digit mobile" required>
                            </div>
                            <div class="mb-2.5">
                                <label class="form-label small fw-semibold">Email (Optional)</label>
                                <input type="email" name="email" class="form-control" placeholder="your@email.com">
                            </div>
                            <div class="row g-2 mb-2.5">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">State <span class="text-danger">*</span></label>
                                    <select name="state_id" id="courseStateSelect" class="form-select" required>
                                        <option value="">Select State</option>
                                        @foreach($states as $st)
                                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">District <span class="text-danger">*</span></label>
                                    <select name="district_id" id="course_district_id" class="form-select" required>
                                        <option value="">Select District</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Message</label>
                                <textarea name="message" class="form-control" rows="2" placeholder="Ask about batch timings or nearest academy..."></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn bsn-btn-franchise-pill py-2.5">Submit Enquiry &rarr;</button>
                                <a href="{{ route('admission.apply') }}" class="btn bsn-btn-login-pill py-2 text-center">Apply Online Now</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.getElementById('courseStateSelect')?.addEventListener('change', function () {
    const stateId = this.value;
    const distSelect = document.getElementById('course_district_id');
    distSelect.innerHTML = '<option value="">Loading...</option>';
    if (!stateId) {
        distSelect.innerHTML = '<option value="">Select District</option>';
        return;
    }
    fetch('/api/districts/' + stateId)
        .then(r => r.json())
        .then(list => {
            distSelect.innerHTML = '<option value="">Select District</option>';
            list.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                distSelect.appendChild(opt);
            });
        })
        .catch(() => { distSelect.innerHTML = '<option value="">Select District</option>'; });
});
</script>
@endpush
