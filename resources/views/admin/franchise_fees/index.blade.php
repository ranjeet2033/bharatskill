@extends('layouts.admin')

@section('title', 'Franchise & Course Fee Setup - BHARAT SKILLNOVA')

@section('content')
<div class="container-fluid px-0" style="max-width: 1180px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h3 fw-bold text-dark mb-1">
                <i class="fa-solid fa-layer-group text-primary me-2"></i>Franchise &amp; Course Admission Fee Setup
            </h2>
            <p class="text-muted small mb-0">
                Configure different wallet deduction charges for each course and custom overrides for individual franchises.
            </p>
        </div>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="fa-solid fa-sliders me-1"></i> Global Default: ₹{{ number_format($globalDefault, 2) }}
        </a>
    </div>

    <!-- Priority Rule Banner -->
    <div class="alert border-0 shadow-sm rounded-3 mb-4 d-flex flex-wrap align-items-center gap-2 small" style="background:#eff6ff; color:#0B3D91;">
        <i class="fa-solid fa-circle-info fs-5"></i>
        <span>
            <strong>Auto-Deduction Priority:</strong>
            <span class="badge bg-primary ms-1">1. Franchise + Course Override</span>
            <i class="fa-solid fa-arrow-right mx-1"></i>
            <span class="badge bg-warning text-dark">2. Course Default Fee</span>
            <i class="fa-solid fa-arrow-right mx-1"></i>
            <span class="badge bg-secondary">3. Global Default (₹{{ number_format($globalDefault, 2) }})</span>
        </span>
    </div>

    <div class="row g-4">
        <!-- Section 1: Course-wise Default Fee -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0 fs-6">1. Course-wise Default Wallet Fee</h5>
                        <div class="text-muted small">Leave blank to use Global Default (₹{{ number_format($globalDefault, 2) }}).</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.franchise-fees.courses') }}">
                    @csrf
                    <div class="table-responsive" style="max-height: 460px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3">Course</th>
                                    <th style="width: 170px;">Wallet Fee (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-dark">{{ $course->course_name }}</div>
                                            <div class="text-muted font-monospace" style="font-size:0.7rem;">{{ $course->course_code }}</div>
                                        </td>
                                        <td class="pe-3">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">₹</span>
                                                <input type="number"
                                                       step="0.01"
                                                       min="0"
                                                       name="course_fees[{{ $course->id }}]"
                                                       class="form-control"
                                                       value="{{ $course->franchise_registration_fee !== null ? $course->franchise_registration_fee : '' }}"
                                                       placeholder="{{ number_format($globalDefault, 2) }}">
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-center py-4 text-muted">No active courses found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top p-3 text-end">
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Save Course Fees
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Section 2: Franchise + Course Custom Override -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold text-dark mb-0 fs-6">2. Add / Update Franchise + Course Override</h5>
                    <div class="text-muted small">Set a custom charge for a specific franchise &amp; course combination.</div>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.franchise-fees.override.store') }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label small fw-bold">Select Franchise / Academy <span class="text-danger">*</span></label>
                            <select name="centre_id" class="form-select form-select-sm" required>
                                <option value="">-- Choose Franchise --</option>
                                @foreach($centres as $c)
                                    <option value="{{ $c->id }}">{{ $c->centre_name }} ({{ $c->centre_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Select Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-select form-select-sm" required>
                                <option value="">-- Choose Course --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Custom Fee (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="admission_fee" class="form-control form-control-sm" placeholder="e.g. 150.00" required>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success btn-sm px-4 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i> Save Override Fee
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Active Overrides Table -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 px-4 border-bottom fw-bold small text-uppercase text-muted">
                    Active Franchise Overrides ({{ $overrides->count() }})
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Franchise</th>
                                <th>Course</th>
                                <th>Fee</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($overrides as $ov)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark">{{ $ov->centre?->centre_name ?? 'N/A' }}</div>
                                        <div class="text-muted font-monospace" style="font-size:0.7rem;">{{ $ov->centre?->centre_code }}</div>
                                    </td>
                                    <td>{{ $ov->course?->course_name ?? 'N/A' }}</td>
                                    <td class="fw-bold text-success">₹{{ number_format($ov->admission_fee, 2) }}</td>
                                    <td class="text-end pe-3">
                                        <form method="POST" action="{{ route('admin.franchise-fees.override.destroy', $ov) }}" onsubmit="return confirm('Remove this custom override?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Remove Override">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No custom franchise overrides set yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
