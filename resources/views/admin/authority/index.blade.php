@extends('layouts.admin')

@section('title', 'Authority & Staff Management - BHARAT SKILLNOVA')

@section('content')
<div class="container-fluid px-0" style="max-width: 1120px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h3 fw-bold text-dark mb-1">
                <i class="fa-solid fa-signature text-primary me-2"></i>Authority &amp; Staff Management
            </h2>
            <p class="text-muted small mb-0">
                Upload and update official signatures, positions/designations, and Head Office Staff logo. All updates reflect automatically across certificates, marksheets, ID cards, and portals.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="fa-solid fa-sliders me-1"></i> System Settings
            </a>
            <button type="submit" form="authorityForm" class="btn btn-primary shadow-sm px-4">
                <i class="fa-solid fa-floppy-disk me-1"></i> Save Authority &amp; Staff
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.authority.update') }}" id="authorityForm" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- 1. Staff Signature & Position -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0 fs-6">
                            <i class="fa-solid fa-user-tie text-primary me-2"></i>1. Staff Signature &amp; Position
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="staff_signatory_name" class="form-label small fw-bold">Staff Signatory Name <span class="text-danger">*</span></label>
                            <input type="text" name="staff_signatory_name" id="staff_signatory_name" class="form-control @error('staff_signatory_name') is-invalid @enderror" value="{{ old('staff_signatory_name', $authority['staff_signatory_name']) }}" required>
                            @error('staff_signatory_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="staff_position" class="form-label small fw-bold">Staff Position / Designation <span class="text-danger">*</span></label>
                            <input type="text" name="staff_position" id="staff_position" class="form-control @error('staff_position') is-invalid @enderror" value="{{ old('staff_position', $authority['staff_position']) }}" placeholder="e.g. Academic Coordinator" required>
                            @error('staff_position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="staff_signature" class="form-label small fw-bold">Upload Staff Signature</label>
                            <input type="file" name="staff_signature" id="staff_signature" class="form-control form-control-sm @error('staff_signature') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/gif">
                            <div class="form-text small">Transparent PNG/JPG recommended (max 2MB).</div>
                            @error('staff_signature')<div class="invalid-feedback">{{ $message }}</div>@enderror

                            <div class="mt-3 p-3 border rounded bg-light text-center">
                                <img src="{{ !empty($authority['staff_signature']) ? asset('storage/' . $authority['staff_signature']) : asset('images/exam-controller-signature.png') }}" alt="Staff Signature" class="img-fluid" style="max-height: 58px;">
                                <div class="small text-muted mt-1">{{ $authority['staff_signatory_name'] }} &bull; {{ $authority['staff_position'] }}</div>
                                @if(!empty($authority['staff_signature']))
                                    <div class="form-check form-check-inline mt-2 mb-0">
                                        <input class="form-check-input" type="checkbox" name="remove_staff_signature" value="1" id="remove_staff_signature">
                                        <label class="form-check-label small text-danger" for="remove_staff_signature">Reset to default</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Upper Admin Signature & Position -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0 fs-6">
                            <i class="fa-solid fa-user-shield text-warning me-2"></i>2. Upper Admin Signature &amp; Position
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="upper_admin_name" class="form-label small fw-bold">Upper Admin Name <span class="text-danger">*</span></label>
                            <input type="text" name="upper_admin_name" id="upper_admin_name" class="form-control @error('upper_admin_name') is-invalid @enderror" value="{{ old('upper_admin_name', $authority['upper_admin_name']) }}" required>
                            @error('upper_admin_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="upper_admin_position" class="form-label small fw-bold">Upper Admin Position / Designation <span class="text-danger">*</span></label>
                            <input type="text" name="upper_admin_position" id="upper_admin_position" class="form-control @error('upper_admin_position') is-invalid @enderror" value="{{ old('upper_admin_position', $authority['upper_admin_position']) }}" placeholder="e.g. Controller of Examinations" required>
                            @error('upper_admin_position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="upper_admin_signature" class="form-label small fw-bold">Upload Upper Admin Signature</label>
                            <input type="file" name="upper_admin_signature" id="upper_admin_signature" class="form-control form-control-sm @error('upper_admin_signature') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/gif">
                            <div class="form-text small">Used for Upper Admin / Exam Controller blocks on marksheets &amp; certificates.</div>
                            @error('upper_admin_signature')<div class="invalid-feedback">{{ $message }}</div>@enderror

                            <div class="mt-3 p-3 border rounded bg-light text-center">
                                <img src="{{ !empty($authority['upper_admin_signature']) ? asset('storage/' . $authority['upper_admin_signature']) : asset('images/exam-controller-signature.png') }}" alt="Upper Admin Signature" class="img-fluid" style="max-height: 58px;">
                                <div class="small text-muted mt-1">{{ $authority['upper_admin_name'] }} &bull; {{ $authority['upper_admin_position'] }}</div>
                                @if(!empty($authority['upper_admin_signature']))
                                    <div class="form-check form-check-inline mt-2 mb-0">
                                        <input class="form-check-input" type="checkbox" name="remove_upper_admin_signature" value="1" id="remove_upper_admin_signature">
                                        <label class="form-check-label small text-danger" for="remove_upper_admin_signature">Reset to default</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Head Office Signature & Position -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0 fs-6">
                            <i class="fa-solid fa-building-columns text-success me-2"></i>3. Head Office Signature &amp; Position
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="head_office_signatory_name" class="form-label small fw-bold">Head Office Signatory Name <span class="text-danger">*</span></label>
                            <input type="text" name="head_office_signatory_name" id="head_office_signatory_name" class="form-control @error('head_office_signatory_name') is-invalid @enderror" value="{{ old('head_office_signatory_name', $authority['head_office_signatory_name']) }}" required>
                            @error('head_office_signatory_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="head_office_position" class="form-label small fw-bold">Head Office Position / Designation <span class="text-danger">*</span></label>
                            <input type="text" name="head_office_position" id="head_office_position" class="form-control @error('head_office_position') is-invalid @enderror" value="{{ old('head_office_position', $authority['head_office_position']) }}" placeholder="e.g. Director / Head Office" required>
                            @error('head_office_position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="head_office_signature" class="form-label small fw-bold">Upload Head Office Signature</label>
                            <input type="file" name="head_office_signature" id="head_office_signature" class="form-control form-control-sm @error('head_office_signature') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/gif">
                            <div class="form-text small">Primary Authorised Signatory across all certificates &amp; official documents.</div>
                            @error('head_office_signature')<div class="invalid-feedback">{{ $message }}</div>@enderror

                            <div class="mt-3 p-3 border rounded bg-light text-center">
                                <img src="{{ !empty($authority['head_office_signature']) ? asset('storage/' . $authority['head_office_signature']) : asset('images/deepak-kumar-signature.png') }}" alt="Head Office Signature" class="img-fluid" style="max-height: 58px;">
                                <div class="small text-muted mt-1">{{ $authority['head_office_signatory_name'] }} &bull; {{ $authority['head_office_position'] }}</div>
                                @if(!empty($authority['head_office_signature']))
                                    <div class="form-check form-check-inline mt-2 mb-0">
                                        <input class="form-check-input" type="checkbox" name="remove_head_office_signature" value="1" id="remove_head_office_signature">
                                        <label class="form-check-label small text-danger" for="remove_head_office_signature">Reset to default</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Head Office Staff Logo & Signature -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0 fs-6">
                            <i class="fa-solid fa-stamp text-primary me-2"></i>4. Head Office Staff Logo &amp; Signature
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="head_office_staff_name" class="form-label small fw-bold">H.O. Staff Name</label>
                                <input type="text" name="head_office_staff_name" id="head_office_staff_name" class="form-control form-control-sm" value="{{ old('head_office_staff_name', $authority['head_office_staff_name']) }}">
                            </div>
                            <div class="col-sm-6">
                                <label for="head_office_staff_position" class="form-label small fw-bold">H.O. Staff Position</label>
                                <input type="text" name="head_office_staff_position" id="head_office_staff_position" class="form-control form-control-sm" value="{{ old('head_office_staff_position', $authority['head_office_staff_position']) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="head_office_staff_logo" class="form-label small fw-bold">Upload Head Office Staff Logo</label>
                            <input type="file" name="head_office_staff_logo" id="head_office_staff_logo" class="form-control form-control-sm @error('head_office_staff_logo') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/gif">
                            <div class="form-text small">Editable/replaceable anytime by Super Admin without developer help.</div>
                            @error('head_office_staff_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(!empty($authority['head_office_staff_logo']))
                                <div class="mt-2 p-2 border rounded bg-light text-center">
                                    <img src="{{ asset('storage/' . $authority['head_office_staff_logo']) }}" alt="Head Office Staff Logo" class="img-fluid" style="max-height: 52px;">
                                    <div class="form-check form-check-inline d-block mt-1 mb-0">
                                        <input class="form-check-input" type="checkbox" name="remove_head_office_staff_logo" value="1" id="remove_head_office_staff_logo">
                                        <label class="form-check-label small text-danger" for="remove_head_office_staff_logo">Remove Logo</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="head_office_staff_signature" class="form-label small fw-bold">Upload Head Office Staff Signature</label>
                            <input type="file" name="head_office_staff_signature" id="head_office_staff_signature" class="form-control form-control-sm @error('head_office_staff_signature') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/gif">
                            @error('head_office_staff_signature')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(!empty($authority['head_office_staff_signature']))
                                <div class="mt-2 p-2 border rounded bg-light text-center">
                                    <img src="{{ asset('storage/' . $authority['head_office_staff_signature']) }}" alt="Head Office Staff Signature" class="img-fluid" style="max-height: 52px;">
                                    <div class="form-check form-check-inline d-block mt-1 mb-0">
                                        <input class="form-check-input" type="checkbox" name="remove_head_office_staff_signature" value="1" id="remove_head_office_staff_signature">
                                        <label class="form-check-label small text-danger" for="remove_head_office_staff_signature">Remove Signature</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">
                <i class="fa-solid fa-floppy-disk me-2"></i>Save All Authority &amp; Staff Updates
            </button>
        </div>
    </form>
</div>
@endsection
