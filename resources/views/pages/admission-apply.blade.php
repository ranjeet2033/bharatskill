@extends('layouts.app')

@section('title', 'Online Student Admission Application | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))
@section('meta_description', 'Apply online for skill development and computer courses at any authorized Bharat SkillNova academy across India.')

@section('content')
    <section class="dce-page-banner">
        <div class="container">
            <span class="badge px-3 py-1 mb-2 fw-semibold" style="background:rgba(255,138,0,0.2); color:#FFB74D; border-radius:6px;">
                <i class="fa-solid fa-user-plus me-1"></i> Academic Enrolment {{ date('Y') }}-{{ date('y', strtotime('+1 year')) }}
            </span>
            <h1>New Student Registration</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.login') }}">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">New Student Registration</li>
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
                <a href="{{ route('admission.apply') }}" class="bsn-subnav-link active">
                    <i class="fa-solid fa-user-plus"></i><span>New Registration</span>
                </a>
                <a href="{{ route('mock-tests.index') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-laptop-code text-warning"></i><span>Study &amp; Mock Tests</span>
                </a>
                <a href="{{ route('admission.status') }}" class="bsn-subnav-link">
                    <i class="fa-solid fa-magnifying-glass text-info"></i><span>Admission Status</span>
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white shadow-sm p-4 p-md-5" style="border-radius:12px; border:1px solid #e2e8f0; border-top:4px solid #0B3D91;">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-4 mb-4 border-bottom">
                            <div>
                                <span class="badge px-2.5 py-1 mb-2 fw-semibold" style="background:#eff6ff; color:#0B3D91; border-radius:4px;">
                                    OFFICIAL ADMISSION FORM
                                </span>
                                <h2 class="h4 fw-bold mb-1" style="color:#0B3D91;">Student Admission Application</h2>
                                <p class="text-muted small mb-0">Fill out your academic and personal details accurately. Roll number and Student ID are issued after academy verification.</p>
                            </div>
                            <a href="{{ route('admission.status') }}" class="btn btn-sm btn-outline-secondary fw-semibold flex-shrink-0 px-3 py-2" style="border-radius:6px;">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Track Existing Application
                            </a>
                        </div>

                        @if(!empty($isClosed))
                            <div class="text-center py-5 px-3">
                                <div class="rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width:68px;height:68px;font-size:1.75rem;">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <h3 class="h4 fw-bold mb-2" style="color:#0B3D91;">Student Self-Registration Currently Closed</h3>
                                <p class="text-muted mx-auto mb-4" style="max-width: 520px;">
                                    Online self-registration is currently disabled by Head Office to prevent unverified entries. Please contact your nearest Authorized Study Centre for admission assistance.
                                </p>
                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    <a href="{{ route('franchise.search') }}" class="btn bsn-btn-primary-pill px-4">Find Study Centre &rarr;</a>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary rounded-pill px-4">Contact Head Office</a>
                                </div>
                            </div>
                        @else
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:8px;">
                                <strong class="d-block mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please correct the following errors:</strong>
                                <ul class="mb-0 small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admission.apply.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Centre & Course Selection -->
                            <div class="p-3 p-md-4 mb-4" style="background-color: #f8fafc; border:1px solid #e2e8f0; border-left: 4px solid #0B3D91; border-radius:10px;">
                                <h3 class="h6 fw-bold mb-3" style="color:#0B3D91;">
                                    <i class="fa-solid fa-graduation-cap me-2"></i>1. Study Centre &amp; Course Selection
                                </h3>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="centreSelect" class="form-label small fw-semibold">Target Study Centre <span class="text-danger">*</span></label>
                                        <select id="centreSelect" name="centre_id" class="form-select @error('centre_id') is-invalid @enderror" required>
                                            <option value="">-- Select Nearest Study Centre --</option>
                                            @foreach($centres as $cnt)
                                                <option value="{{ $cnt->id }}" {{ old('centre_id') == $cnt->id ? 'selected' : '' }}>
                                                    [{{ $cnt->centre_code }}] {{ $cnt->centre_name }} ({{ $cnt->city ?? $cnt->district?->name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('centre_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="courseSelect" class="form-label small fw-semibold">Desired Course <span class="text-danger">*</span></label>
                                        <select id="courseSelect" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                            <option value="">-- Select Course --</option>
                                            @foreach($courses as $crs)
                                                <option value="{{ $crs->id }}" {{ old('course_id') == $crs->id ? 'selected' : '' }}>
                                                    {{ $crs->course_name }} ({{ $crs->course_code }} - {{ $crs->duration }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Personal Particulars -->
                            <h3 class="h6 fw-bold text-dark border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-user me-2" style="color:#0B3D91;"></i>2. Candidate Personal Particulars
                            </h3>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Full Name (As per 10th Certificate) <span class="text-danger">*</span></label>
                                    <input type="text" name="applicant_name" class="form-control @error('applicant_name') is-invalid @enderror"
                                           placeholder="Enter your full name" value="{{ old('applicant_name') }}" required>
                                    @error('applicant_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Father's / Guardian's Name <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name" class="form-control @error('father_name') is-invalid @enderror"
                                           placeholder="Enter father's name" value="{{ old('father_name') }}" required>
                                    @error('father_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror"
                                           placeholder="Enter mother's name" value="{{ old('mother_name') }}">
                                    @error('mother_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label small fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror"
                                           value="{{ old('dob') }}" required>
                                    @error('dob') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label small fw-semibold">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Mobile / WhatsApp Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                           placeholder="10-digit mobile number" value="{{ old('mobile') }}" maxlength="15" required>
                                    @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Email Address</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                           placeholder="name@example.com" value="{{ old('email') }}">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Highest Educational Qualification</label>
                                    <input type="text" name="highest_qualification" class="form-control @error('highest_qualification') is-invalid @enderror"
                                           placeholder="e.g. 10th Pass, 12th Pass, BCA, B.Sc" value="{{ old('highest_qualification') }}">
                                    @error('highest_qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <!-- 3. Address Details -->
                            <h3 class="h6 fw-bold text-dark border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-map-location-dot me-2" style="color:#0F9D58;"></i>3. Residential / Postal Address
                            </h3>
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Permanent Address <span class="text-danger">*</span></label>
                                    <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror"
                                              placeholder="House / Street / Village, Post Office" required>{{ old('address') }}</textarea>
                                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="stateSelect" class="form-label small fw-semibold">State <span class="text-danger">*</span></label>
                                    <select name="state_id" id="stateSelect" class="form-select dce-state-select @error('state_id') is-invalid @enderror" data-district-target="districtSelect" required>
                                        <option value="">Select State</option>
                                        @foreach($states as $st)
                                            <option value="{{ $st->id }}" {{ old('state_id') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('state_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="districtSelect" class="form-label small fw-semibold">District <span class="text-danger">*</span></label>
                                    <select name="district_id" id="districtSelect" class="form-select @error('district_id') is-invalid @enderror" required>
                                        <option value="">Select District</option>
                                    </select>
                                    @error('district_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small fw-semibold">City / Tehsil <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                                           placeholder="City" value="{{ old('city') }}" required>
                                    @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small fw-semibold">PIN Code <span class="text-danger">*</span></label>
                                    <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror"
                                           placeholder="6-digit PIN" value="{{ old('pincode') }}" maxlength="10" required>
                                    @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <!-- 4. Document Uploads -->
                            <h3 class="h6 fw-bold text-dark border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-file-arrow-up me-2" style="color:#FF8A00;"></i>4. Document Verification Uploads
                            </h3>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="p-3 bg-light h-100" style="border:1px solid #e2e8f0; border-radius:8px;">
                                        <label class="form-label small fw-semibold">Passport Sized Photograph</label>
                                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                                        <div class="form-text small">JPEG/PNG, Max 2MB. Clear frontal headshot.</div>
                                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 bg-light h-100" style="border:1px solid #e2e8f0; border-radius:8px;">
                                        <label class="form-label small fw-semibold">Candidate Signature <span class="text-danger">*</span></label>
                                        <input type="file" name="signature" class="form-control @error('signature') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" required>
                                        <div class="form-text small">JPEG/PNG, Max 2MB. Sign on white paper.</div>
                                        @error('signature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 bg-light h-100" style="border:1px solid #e2e8f0; border-radius:8px;">
                                        <label class="form-label small fw-semibold">Identity Proof / Marksheet</label>
                                        <input type="file" name="id_proof" class="form-control @error('id_proof') is-invalid @enderror" accept="application/pdf,image/jpeg,image/png,image/webp">
                                        <div class="form-text small">PDF/JPEG/PNG, Max 5MB. Aadhaar or 10th.</div>
                                        @error('id_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Declaration & DPDP Act 2023 Consent -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="declarationCheck" required>
                                <label class="form-check-label small text-muted" for="declarationCheck">
                                    I hereby declare that the particulars provided in this admission form are true, complete and authentic. I agree to abide by all academic standards, fee schedules and disciplinary regulations of {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}.
                                </label>
                            </div>
                            <div class="form-check mb-4 p-3 bg-light border" style="border-radius:8px;">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="dpdp_consent" value="1" id="dpdpAdmissionConsent" required>
                                <label class="form-check-label small text-dark" for="dpdpAdmissionConsent">
                                    <strong>DPDP Act 2023 Consent:</strong> I consent to Bharat SkillNova collecting and processing my personal/academic data for admission, ERP records, examinations, and certificate verification. <em>If the applicant is under 18 years of age, verifiable parent/guardian consent is confirmed by submitting this form.</em>
                                    (<a href="{{ route('policy.data-protection') }}" target="_blank">Data Protection Policy</a>)
                                </label>
                            </div>

                            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 pt-2">
                                <button type="submit" class="btn bsn-btn-franchise-pill px-4 py-3 fw-bold fs-6 w-100 w-sm-auto">
                                    <i class="fa-solid fa-paper-plane me-2"></i> Submit Official Application
                                </button>
                                <div class="small text-muted">
                                    Already submitted? <a href="{{ route('admission.status') }}" class="fw-semibold text-decoration-none" style="color:#0B3D91;">Track admission status &rarr;</a>
                                </div>
                            </div>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stateSelect = document.getElementById('stateSelect');
    const districtSelect = document.getElementById('districtSelect');
    const oldDistrictId = "{{ old('district_id') }}";

    function loadDistricts(stateId, selectedDistrict = '') {
        if (!districtSelect) return;
        if (!stateId) {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            return;
        }

        districtSelect.innerHTML = '<option value="">Loading districts...</option>';

        fetch(`/api/districts/${stateId}`)
            .then(res => res.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="">Select District</option>';
                if (data && data.length > 0) {
                    data.forEach(d => {
                        const opt = document.createElement('option');
                        opt.value = d.id;
                        opt.textContent = d.name;
                        if (selectedDistrict && selectedDistrict == d.id) {
                            opt.selected = true;
                        }
                        districtSelect.appendChild(opt);
                    });
                } else {
                    districtSelect.innerHTML = '<option value="">No districts found</option>';
                }
            })
            .catch(() => {
                districtSelect.innerHTML = '<option value="">Failed to load districts</option>';
            });
    }

    if (stateSelect) {
        stateSelect.addEventListener('change', function() {
            loadDistricts(this.value);
        });

        if (stateSelect.value) {
            loadDistricts(stateSelect.value, oldDistrictId);
        }
    }
});
</script>
@endpush
