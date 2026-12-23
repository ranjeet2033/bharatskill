@extends('layouts.app')

@section('title', 'Courses Directory | BHARAT SKILLNOVA')
@section('meta_description', 'Explore certified Computer & IT, Accounting & GST, Digital Skills, and Vocational courses at Bharat SkillNova Development Mission.')

@section('content')
    <!-- Compact Bharat SkillNova Header -->
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,138,0,0.2);color:#FFB74D;">
                <i class="fa-solid fa-graduation-cap me-1"></i> Certified Skill Programs
            </span>
            <h1>Explore Certified Courses</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Courses</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-4 py-lg-5">
        <div class="container">
            <!-- Search, Category Filter & Result Count -->
            <div class="bg-white rounded-4 p-3 p-md-4 shadow-sm border mb-4">
                <form action="{{ route('courses.index') }}" method="GET" class="row g-2.5 align-items-center">
                    <div class="col-12 col-md-5">
                        <label for="courseSearchInput" class="visually-hidden">Search courses</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="search" id="courseSearchInput" name="search" class="form-control border-start-0" placeholder="Search course name, code or keyword..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-12 col-sm-7 col-md-4">
                        <label for="courseCategorySelect" class="visually-hidden">Course Category</label>
                        <select id="courseCategorySelect" name="category" class="form-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ ($selectedCategorySlug ?? request('category')) == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-5 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn bsn-btn-primary-pill flex-grow-1 py-2">
                            <i class="fa-solid fa-filter me-1"></i> Apply Filters
                        </button>
                        @if(request()->filled('search') || request()->filled('category'))
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary px-3 py-2" title="Clear Filters" aria-label="Clear Filters">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top small">
                    <span class="text-muted">
                        Showing <strong style="color:#0B3D91;">{{ $courses->total() }}</strong> {{ \Illuminate\Support\Str::plural('course', $courses->total()) }}
                        @if(request('category')) in <span class="badge bg-primary-subtle text-primary">{{ request('category') }}</span>@endif
                        @if(request('search')) matching <span class="badge bg-warning-subtle text-dark">"{{ request('search') }}"</span>@endif
                    </span>
                    <a href="{{ route('admission.apply') }}" class="fw-semibold text-decoration-none" style="color:#0F9D58;">
                        Direct Student Registration &rarr;
                    </a>
                </div>
            </div>

            <!-- Courses Grid -->
            @if($courses->isEmpty())
                <div class="bg-white rounded-4 p-5 text-center shadow-sm border">
                    <span class="bsn-circle-icon blue mx-auto mb-3"><i class="fa-solid fa-folder-open"></i></span>
                    <h2 class="h5 fw-bold mb-1">No courses found matching your criteria</h2>
                    <p class="text-muted small mb-3">Try clearing your search keyword or selecting "All Categories".</p>
                    <a href="{{ route('courses.index') }}" class="btn bsn-btn-primary-pill px-4">View All Courses</a>
                </div>
            @else
                <div class="row g-3 g-lg-4">
                    @foreach($courses as $idx => $course)
                        @php
                            $iconVariants = [
                                ['fa-laptop-code', '#0B3D91'],
                                ['fa-award', '#0F9D58'],
                                ['fa-chart-line', '#FF8A00'],
                                ['fa-layer-group', '#6746b8'],
                            ];
                            [$cIcon, $cColor] = $iconVariants[$idx % count($iconVariants)];
                            $cleanTitle = \Illuminate\Support\Str::title(strtolower($course->course_name));
                            $rawSyllabus = strip_tags((string) ($course->syllabus ?? ''));
                            $rawSyllabus = preg_replace('/Semester\s*\d+\s*:\s*/i', '', $rawSyllabus);
                            $rawSyllabus = trim(preg_replace('/\s*[-–]+\s*/', ' • ', $rawSyllabus), " \t\n\r\0\x0B•-");
                            $cleanSummary = $rawSyllabus !== ''
                                ? \Illuminate\Support\Str::limit($rawSyllabus, 92)
                                : 'Structured theory, hands-on practical lab training, and QR-verified certification.';
                        @endphp
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="bsn-course-card">
                                <!-- Soft-Tinted Executive Card Header -->
                                <div class="bsn-course-card-header">
                                    <div class="d-flex align-items-center gap-2.5 min-w-0">
                                        <span class="bsn-course-icon-box" style="color: {{ $cColor }};">
                                            <i class="fa-solid {{ $cIcon }}"></i>
                                        </span>
                                        <span class="bsn-course-code-badge">{{ $course->course_code }}</span>
                                    </div>
                                    <span class="bsn-course-cat-pill">
                                        {{ $course->category->name ?? 'Certified' }}
                                    </span>
                                </div>

                                <!-- Card Body -->
                                <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                    <h2 class="fw-bold mb-2" style="font-size: 1.02rem; line-height: 1.38; min-height: 2.76em;">
                                        <a href="{{ route('courses.show', $course->slug) }}" class="text-dark text-decoration-none">
                                            {{ $cleanTitle }}
                                        </a>
                                    </h2>
                                    <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.55; font-size: 0.83rem;">
                                        {{ $cleanSummary }}
                                    </p>

                                    <!-- 2-Column Metadata -->
                                    <div class="bsn-course-meta-grid mb-3">
                                        <div class="bsn-course-meta-item">
                                            <small><i class="fa-regular fa-clock text-primary me-1"></i>Duration</small>
                                            <span title="{{ $course->duration ?: 'Flexible' }}">{{ $course->duration ?: 'Flexible' }}</span>
                                        </div>
                                        <div class="bsn-course-meta-item">
                                            <small><i class="fa-solid fa-user-check text-success me-1"></i>Eligibility</small>
                                            <span title="{{ $course->eligibility ?: 'Open' }}">{{ $course->eligibility ?: 'Open' }}</span>
                                        </div>
                                    </div>

                                    <!-- Footer Action -->
                                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                                        <div class="d-flex align-items-center gap-1.5 small fw-semibold" style="color:#0F9D58;">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>QR-Verified</span>
                                        </div>
                                        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-sm btn-primary px-3 py-1.5">
                                            View Course <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
