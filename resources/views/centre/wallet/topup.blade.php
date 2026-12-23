@extends('layouts.centre')

@section('title', 'Request Academy Coins (Cash) - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
<div class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <a href="{{ route('centre.wallet.index') }}" class="btn btn-outline-secondary btn-sm mb-2 px-3" style="border-radius:6px;">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Coin Ledger
            </a>
            <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark p-2 shadow-sm" style="border-radius:6px;">
                    <i class="fa-solid fa-coins"></i>
                </span>
                Request Academy Coins (Cash Mode)
            </h3>
            <p class="text-muted small mb-0">Online payment is disabled. Submit a Cash Coin Request after depositing Cash at Head Office or via Cash Receipt Slip.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge bg-white text-dark border px-3 py-2 shadow-sm" style="border-radius:6px;">
                <i class="fa-solid fa-building-columns text-primary me-1"></i> {{ $centre->centre_code }} &bull; {{ $centre->centre_name }}
            </span>
            <span class="badge bg-primary text-white px-3 py-2 shadow-sm font-monospace" style="border-radius:6px;">
                <i class="fa-solid fa-coins text-warning me-1"></i> Balance: {{ number_format($coinBalance ?? ($wallet?->balance ?? 0), 0) }} Coins
            </span>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check text-success me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <strong class="d-block mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please fix the following:</strong>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm bg-white p-4" style="border-radius:10px; border-top: 3px solid #0B3D91 !important;">
            <div class="alert alert-info border-0 small mb-4" style="border-radius:8px;">
                <i class="fa-solid fa-money-bill-wave me-2"></i>
                <strong>Cash-Only Coin System:</strong> 1 Coin = <strong>₹{{ number_format($coinRate ?? 1, 2) }}</strong>. Submit your Cash deposit / receipt details below. Head Office Super Admin will verify and credit Coins to your Academy Wallet.
            </div>

            <form action="{{ route('centre.wallet.topup.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Quick Select Cash Amount (₹)</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach([500, 1000, 2500, 5000, 10000] as $preset)
                            <button type="button" class="btn btn-sm btn-outline-primary coin-preset-btn" data-amount="{{ $preset }}" style="border-radius:6px;">
                                ₹{{ number_format($preset) }} ({{ number_format($preset / ($coinRate ?? 1)) }} Coins)
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="cashAmountInput" class="form-label small fw-bold">Cash Amount Paid (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="1" min="100" id="cashAmountInput" name="amount" class="form-control fw-bold" value="{{ old('amount', 1000) }}" required>
                        <div class="form-text small text-success fw-semibold" id="coinsPreviewText">
                            Coins to be Credited: {{ number_format(1000 / ($coinRate ?? 1), 0) }} Coins
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="paymentModeSelect" class="form-label small fw-bold">Cash / Offline Mode <span class="text-danger">*</span></label>
                        <select id="paymentModeSelect" name="payment_mode" class="form-select" required>
                            <option value="cash" {{ old('payment_mode', 'cash') === 'cash' ? 'selected' : '' }}>Cash Handover / Head Office Cash</option>
                            <option value="bank_transfer" {{ old('payment_mode') === 'bank_transfer' ? 'selected' : '' }}>Bank Cash Deposit Slip</option>
                            <option value="cheque" {{ old('payment_mode') === 'cheque' ? 'selected' : '' }}>Cheque / Demand Draft</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="refNoInput" class="form-label small fw-bold">Cash Receipt / Slip No. <span class="text-danger">*</span></label>
                        <input type="text" id="refNoInput" name="reference_no" class="form-control font-monospace" placeholder="e.g. CASH-2026-001" value="{{ old('reference_no') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="slipUploadInput" class="form-label small fw-bold">Upload Cash Receipt / Slip (Optional)</label>
                        <input type="file" id="slipUploadInput" name="payment_slip" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="col-12">
                        <label for="notesInput" class="form-label small fw-bold">Remarks / Handover Details</label>
                        <input type="text" id="notesInput" name="notes" class="form-control" placeholder="e.g. Paid cash to Head Office representative" value="{{ old('notes') }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary fw-bold px-4 py-2.5" style="border-radius:6px;">
                    <i class="fa-solid fa-paper-plane me-2"></i> Submit Cash Coin Request
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-white p-4 mb-3" style="background: linear-gradient(135deg, #0B3D91 0%, #1e293b 100%); border-radius:10px;">
            <div class="small text-uppercase opacity-75 fw-bold mb-1">Current Academy Balance</div>
            <div class="h2 fw-bold text-warning mb-1">
                <i class="fa-solid fa-coins me-1"></i> {{ number_format($coinBalance ?? ($wallet?->balance ?? 0), 0) }} Coins
            </div>
            <div class="small opacity-75">Equivalent Value: ₹{{ number_format(($coinBalance ?? ($wallet?->balance ?? 0)) * ($coinRate ?? 1), 2) }} (1 Coin = ₹{{ $coinRate ?? 1 }})</div>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4" style="border-radius:10px;">
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-circle-info text-primary me-1"></i> How Coins Work</h6>
            <ul class="small text-muted ps-3 mb-0 d-grid gap-2">
                <li><strong>No Online Payment:</strong> All settlements are processed in Cash via Head Office verification.</li>
                <li><strong>Instant Approval:</strong> Once Super Admin verifies your Cash Receipt, Coins are credited immediately.</li>
                <li><strong>Transparent Ledger:</strong> Every Coin credit and deduction is logged with reference numbers.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rate = {{ (float) ($coinRate ?? 1) }};
    const input = document.getElementById('cashAmountInput');
    const preview = document.getElementById('coinsPreviewText');
    function updatePreview() {
        const amt = parseFloat(input?.value || 0);
        const coins = rate > 0 ? Math.floor(amt / rate) : 0;
        if (preview) preview.textContent = 'Coins to be Credited: ' + coins.toLocaleString() + ' Coins';
    }
    input?.addEventListener('input', updatePreview);
    document.querySelectorAll('.coin-preset-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (input) {
                input.value = this.dataset.amount;
                updatePreview();
            }
        });
    });
});
</script>
@endsection
