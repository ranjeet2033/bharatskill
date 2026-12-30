@extends('layouts.centre')

@section('title', 'Direct Student Admission Registration - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
<div class="mb-4">
    <a href="{{ route('centre.students.index') }}" class="btn btn-outline-secondary btn-sm rounded-2 mb-2">
        <i class="fa-solid fa-arrow-left me-1"></i>Back to Directory
    </a>
    <h3 class="fw-bold text-dark mb-1">
        <i class="fa-solid fa-user-plus text-primary me-2"></i>New Candidate Admission Registration
    </h3>
    <p class="text-muted small mb-0">Direct admission enrollment for Study Centre {{ $centre->centre_name }} ({{ $centre->centre_code }}). Roll Number and Registration Number will be generated automatically.</p>
</div>

<div id="wallet_top_alert" class="alert alert-danger border-0 shadow-sm rounded-4 p-4 mb-4 {{ $hasSufficientBalance ? 'd-none' : '' }}">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-circle fs-4">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h5 class="fw-bold text-danger mb-1" id="wallet_top_alert_title">{{ !empty($isWalletFrozen) ? 'Centre Wallet is Frozen!' : 'Insufficient Wallet Balance for Student Admission!' }}</h5>
                <p class="mb-0 text-dark" id="wallet_top_alert_body">
                    @if(!empty($isWalletFrozen))
                        Your Academy Coin Wallet is currently frozen. Please contact Head Office before registering chargeable admissions.
                    @else
                        Candidate admission requires <strong id="top_required_coins_text">{{ number_format($requiredAdmissionFee, 2) }} Coins</strong>.
                        Your current wallet balance is <strong class="text-danger font-monospace">{{ number_format($walletBalance, 2) }} Coins</strong>.
                        Admissions are blocked until your wallet is recharged or a lower-fee course is selected.
                    @endif
                </p>
            </div>
        </div>
        <div>
            <a href="{{ route('centre.wallet.topup') }}" class="btn btn-success fw-bold px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2">
                <i class="fa-solid fa-wallet"></i>
                <span>Top Up Academy Coins</span>
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('centre.students.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <!-- Left Column: Personal & Academic Details -->
        <div class="col-lg-8">
            <!-- 1. Personal Identity Details -->
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-user text-primary me-2"></i>1. Candidate Personal Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Candidate Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', request('name')) }}" placeholder="As per matriculation certificate" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Father's Name <span class="text-danger">*</span></label>
                            <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" placeholder="Father's full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mother's Name</label>
                            <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}" placeholder="Mother's full name">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span> <small class="text-muted">(Default Password)</small></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">+91</span>
                                <input type="text" name="mobile" class="form-control" maxlength="10" value="{{ old('mobile', request('mobile')) }}" placeholder="10-digit mobile" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address <small class="text-muted">(Optional)</small></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="candidate@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alternate Mobile</label>
                            <input type="text" name="alternate_mobile" class="form-control" value="{{ old('alternate_mobile') }}" placeholder="Parent/Guardian contact">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Highest Educational Qualification</label>
                            <input type="text" name="highest_qualification" class="form-control" value="{{ old('highest_qualification') }}" placeholder="e.g. 10th, 12th, Graduate">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Address & Geography -->
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-location-dot text-danger me-2"></i>2. Residential Address</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                            <select name="state_id" id="state_select" class="form-select" required>
                                <option value="">Select State</option>
                                @foreach($states as $st)
                                <option value="{{ $st->id }}" {{ old('state_id') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">District <span class="text-danger">*</span></label>
                            <select name="district_id" id="district_select" class="form-select" required>
                                <option value="">Select District</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">City / Town <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="City" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Street Address / House No <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Full address" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Postal Pincode <span class="text-danger">*</span></label>
                            <input type="text" name="pincode" class="form-control" maxlength="10" value="{{ old('pincode') }}" placeholder="6-digit pincode" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Course Enrollment & Batch -->
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-graduation-cap text-success me-2"></i>3. Course Enrollment & Batch Allocation</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Enrolled Course <span class="text-danger">*</span></label>
                            <select name="course_id" id="course_select" class="form-select" required>
                                <option value="">Select Computer Course</option>
                                @foreach($courses as $c)
                                <option value="{{ $c->id }}" data-fee="{{ $c->default_course_fee }}" data-required-coins="{{ $courseRequiredCoins[$c->id] ?? ($defaultRequiredCoins ?? $requiredAdmissionFee) }}" {{ old('course_id', request('course_id')) == $c->id ? 'selected' : '' }}>
                                    {{ $c->course_code }} - {{ $c->course_name }} ({{ $c->duration_months }} Months)
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Centre Batch / Lab Shift</label>
                            <select name="batch_id" class="form-select">
                                <option value="">Assign Batch Later / Open Shift</option>
                                @foreach($batches as $b)
                                <option value="{{ $b->id }}" {{ old('batch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->batch_name }} ({{ $b->start_time }} - {{ $b->end_time }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Standard Course Fee (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="course_fee" id="course_fee_input" class="form-control" value="{{ old('course_fee', 0) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Approved Concession / Discount (₹)</label>
                            <input type="number" step="0.01" name="discount_amount" class="form-control" value="{{ old('discount_amount', 0) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Documents Upload & Submission -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-paperclip text-info me-2"></i>4. Mandatory Documents</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Candidate Passport Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                        <div class="form-text" style="font-size: 0.72rem;">JPG, PNG up to 2MB. Clear frontal view.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Candidate Signature</label>
                        <input type="file" name="signature" class="form-control form-control-sm" accept="image/*">
                        <div class="form-text" style="font-size: 0.72rem;">Signature on plain white paper.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">ID Proof / Aadhaar Copy</label>
                        <input type="file" name="id_proof" class="form-control form-control-sm" accept=".pdf,image/*">
                        <div class="form-text" style="font-size: 0.72rem;">PDF or image up to 5MB.</div>
                    </div>
                </div>
            </div>

            <!-- Centre Affiliation Badge & Wallet Balance Validation Card -->
            <div id="wallet_summary_card" class="card border-0 rounded-4 shadow-sm mb-4 {{ $hasSufficientBalance ? 'bg-light' : 'border-start border-4 border-danger bg-danger-subtle' }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Study Centre:</span>
                        <span class="badge bg-primary font-monospace">{{ $centre->centre_code }}</span>
                    </div>
                    <div class="fw-bold text-dark small mb-3">{{ $centre->centre_name }}</div>

                    <!-- Wallet Balance & Deduction Breakdown -->
                    <div class="p-3 bg-white rounded-3 border mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small text-muted">Current Wallet Balance:</span>
                            <span id="card_wallet_balance" class="fw-bold font-monospace {{ $hasSufficientBalance ? 'text-success' : 'text-danger' }}">
                                {{ number_format($walletBalance, 2) }} Coins
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small text-muted">Required Admission Coins:</span>
                            <span id="card_required_coins" class="fw-bold font-monospace text-danger">-{{ number_format($requiredAdmissionFee, 2) }} Coins</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="small fw-semibold text-dark">Balance After Admission:</span>
                            <span id="card_projected_balance" class="fw-bold font-monospace {{ $hasSufficientBalance ? 'text-primary' : 'text-danger' }}">
                                {{ number_format($walletBalance - $requiredAdmissionFee, 2) }} Coins
                            </span>
                        </div>
                    </div>

                    <div id="card_blocked_box" class="{{ $hasSufficientBalance ? 'd-none' : '' }}">
                        <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3" id="card_blocked_msg">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            @if(!empty($isWalletFrozen))
                                <strong>Admission Blocked:</strong> Wallet is frozen. Contact Head Office.
                            @else
                                <strong>Admission Blocked:</strong> Balance insufficient. Need <span id="card_shortfall_coins">{{ number_format(max(0, $requiredAdmissionFee - $walletBalance), 2) }}</span> more Coins.
                            @endif
                        </div>

                        <a href="{{ route('centre.wallet.topup') }}" class="btn btn-success w-100 rounded-3 fw-bold shadow-sm mb-2 py-2 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-wallet"></i>
                            <span>Top Up Academy Coins</span>
                        </a>
                    </div>

                    <div id="card_verified_box" class="alert alert-success bg-success-subtle text-success py-2 px-3 small rounded-3 mb-3 border-0 {{ $hasSufficientBalance ? '' : 'd-none' }}">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        <strong>Wallet Verified:</strong> <span id="card_verified_coins">{{ number_format($requiredAdmissionFee, 2) }}</span> Coins will be deducted upon admission.
                    </div>

                    <button type="submit" id="admission_submit_btn" class="btn {{ $hasSufficientBalance ? 'btn-primary' : 'btn-secondary' }} btn-lg w-100 rounded-3 fw-bold shadow-sm" {{ $hasSufficientBalance ? '' : 'disabled' }}>
                        <i class="fa-solid {{ $hasSufficientBalance ? 'fa-check-circle' : 'fa-lock' }} me-1"></i>
                        <span id="admission_submit_label">{{ $hasSufficientBalance ? 'Confirm & Register Candidate' : 'Admission Disabled' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stateSelect = document.getElementById('state_select');
        const districtSelect = document.getElementById('district_select');
        const courseSelect = document.getElementById('course_select');
        const courseFeeInput = document.getElementById('course_fee_input');
        const oldDistrictId = "{{ old('district_id') }}";

        function loadDistricts(stateId, selectedDistrictId = '') {
            districtSelect.innerHTML = '<option value="">Loading districts...</option>';
            if (!stateId) {
                districtSelect.innerHTML = '<option value="">Select District</option>';
                return;
            }

            fetch('/api/districts/' + stateId)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">Select District</option>';
                    data.forEach(d => {
                        const isSel = (selectedDistrictId && selectedDistrictId == d.id) ? 'selected' : '';
                        html += `<option value="${d.id}" ${isSel}>${d.name}</option>`;
                    });
                    districtSelect.innerHTML = html;
                })
                .catch(() => {
                    districtSelect.innerHTML = '<option value="">Failed to load districts</option>';
                });
        }

        // State change -> load districts
        stateSelect.addEventListener('change', function () {
            loadDistricts(this.value);
        });

        // Trigger on page load if state is already selected (e.g. on validation error)
        if (stateSelect.value) {
            loadDistricts(stateSelect.value, oldDistrictId);
        }

        const walletBalance = {{ json_encode((float) $walletBalance) }};
        const defaultRequiredCoins = {{ json_encode((float) ($defaultRequiredCoins ?? $requiredAdmissionFee)) }};
        const isWalletFrozen = {{ json_encode((bool) ($isWalletFrozen ?? false)) }};

        function updateWalletPreviewForCourse() {
            const selected = courseSelect.options[courseSelect.selectedIndex];
            const rawAttr = selected ? selected.getAttribute('data-required-coins') : null;
            const requiredCoins = (rawAttr !== null && rawAttr !== '') ? parseFloat(rawAttr) : defaultRequiredCoins;
            const projected = walletBalance - requiredCoins;
            const sufficient = (requiredCoins <= 0) || (!isWalletFrozen && walletBalance >= requiredCoins);

            const fmt = (n) => Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const cardReq = document.getElementById('card_required_coins');
            const cardProj = document.getElementById('card_projected_balance');
            const cardBal = document.getElementById('card_wallet_balance');
            const cardBox = document.getElementById('wallet_summary_card');
            const topAlert = document.getElementById('wallet_top_alert');
            const topReqText = document.getElementById('top_required_coins_text');
            const blockedBox = document.getElementById('card_blocked_box');
            const verifiedBox = document.getElementById('card_verified_box');
            const verifiedCoins = document.getElementById('card_verified_coins');
            const shortfallCoins = document.getElementById('card_shortfall_coins');
            const submitBtn = document.getElementById('admission_submit_btn');
            const submitLabel = document.getElementById('admission_submit_label');

            if (cardReq) cardReq.textContent = '-' + fmt(requiredCoins) + ' Coins';
            if (cardProj) {
                cardProj.textContent = fmt(projected) + ' Coins';
                cardProj.classList.toggle('text-primary', sufficient);
                cardProj.classList.toggle('text-danger', !sufficient);
            }
            if (cardBal) {
                cardBal.classList.toggle('text-success', sufficient);
                cardBal.classList.toggle('text-danger', !sufficient);
            }
            if (topReqText) topReqText.textContent = fmt(requiredCoins) + ' Coins';
            if (verifiedCoins) verifiedCoins.textContent = fmt(requiredCoins);
            if (shortfallCoins) shortfallCoins.textContent = fmt(Math.max(0, requiredCoins - walletBalance));

            if (cardBox) {
                cardBox.classList.toggle('bg-light', sufficient);
                cardBox.classList.toggle('border-start', !sufficient);
                cardBox.classList.toggle('border-4', !sufficient);
                cardBox.classList.toggle('border-danger', !sufficient);
                cardBox.classList.toggle('bg-danger-subtle', !sufficient);
            }
            if (topAlert) topAlert.classList.toggle('d-none', sufficient);
            if (blockedBox) blockedBox.classList.toggle('d-none', sufficient);
            if (verifiedBox) verifiedBox.classList.toggle('d-none', !sufficient);

            if (submitBtn) {
                submitBtn.disabled = !sufficient;
                submitBtn.classList.toggle('btn-primary', sufficient);
                submitBtn.classList.toggle('btn-secondary', !sufficient);
                const icon = submitBtn.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid ' + (sufficient ? 'fa-check-circle' : 'fa-lock') + ' me-1';
                }
            }
            if (submitLabel) {
                submitLabel.textContent = sufficient ? 'Confirm & Register Candidate' : 'Admission Disabled';
            }
        }

        // Course change -> autofill fee & update wallet balance / submit state
        courseSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const defaultFee = selected.getAttribute('data-fee');
            if (defaultFee && parseFloat(defaultFee) > 0) {
                courseFeeInput.value = defaultFee;
            }
            updateWalletPreviewForCourse();
        });

        updateWalletPreviewForCourse();
    });
</script>
@endpush
@endsection
