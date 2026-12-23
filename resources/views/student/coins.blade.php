@extends('layouts.student')

@section('title', 'Skill Coins & Earn/Use History - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-coins text-warning me-2"></i> My Skill Coins Wallet
            </h4>
            <div class="text-muted small">
                Rule: <span class="badge bg-warning text-dark fw-bold">1 Coin = ₹{{ number_format($coinRate, 0) }} (100% Face Value)</span>
                &bull; Track your earned coins, value, and fee redemptions.
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('student.fees') }}" class="btn btn-outline-primary btn-sm rounded-2 fw-semibold">
                <i class="fa-solid fa-receipt me-1"></i> Fee Ledger
            </a>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-2 fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 text-white" style="background: linear-gradient(135deg, #0B3D91 0%, #1e3a8a 100%);">
                <div class="card-body p-3 p-md-4">
                    <div class="small text-white-50 text-uppercase fw-semibold mb-1" style="font-size: 0.7rem;">Coin Balance</div>
                    <div class="fs-3 fw-bold text-warning mb-1"><i class="fa-solid fa-coins me-1"></i>{{ number_format($coinBalance) }}</div>
                    <div class="small text-white-50">Available Skill Coins</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white border-start border-4 border-success">
                <div class="card-body p-3 p-md-4">
                    <div class="text-muted small text-uppercase fw-semibold mb-1" style="font-size: 0.7rem;">Coin Value (1 = ₹{{ number_format($coinRate, 0) }})</div>
                    <div class="fs-3 fw-bold text-success mb-1">₹{{ number_format($coinValue, 2) }}</div>
                    <div class="small text-muted">100% Redeemable Value</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white border-start border-4 border-primary">
                <div class="card-body p-3 p-md-4">
                    <div class="text-muted small text-uppercase fw-semibold mb-1" style="font-size: 0.7rem;">Total Earned</div>
                    <div class="fs-3 fw-bold text-primary mb-1">+{{ number_format($totalEarned) }}</div>
                    <div class="small text-muted">Coins credited to you</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white border-start border-4 border-warning">
                <div class="card-body p-3 p-md-4">
                    <div class="text-muted small text-uppercase fw-semibold mb-1" style="font-size: 0.7rem;">Total Used</div>
                    <div class="fs-3 fw-bold text-dark mb-1">-{{ number_format($totalUsed) }}</div>
                    <div class="small text-muted">Coins redeemed</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Redeem / Use Coins -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="fa-solid fa-hand-holding-dollar text-success me-2"></i>Use Coins for Course Fee
                </h5>
                <p class="text-muted small mb-3">
                    Redeem your Skill Coins at <strong>1 Coin = ₹{{ number_format($coinRate, 0) }} (100% value)</strong> to pay pending course fees and generate an official receipt.
                </p>

                <div class="p-3 rounded-3 bg-light border mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Available Coins:</span>
                        <strong class="text-dark">{{ number_format($coinBalance) }} Coins (₹{{ number_format($coinValue, 2) }})</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Pending Fee Due:</span>
                        <strong class="text-danger">₹{{ number_format($totalDues, 2) }}</strong>
                    </div>
                </div>

                @if($admission && $coinBalance > 0 && $totalDues > 0)
                    @php $maxRedeemable = (int) min($coinBalance, floor($totalDues / max(1, $coinRate))); @endphp
                    @if($maxRedeemable >= 1)
                        <form method="POST" action="{{ route('student.coins.redeem') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="redeemCoinsInput" class="form-label small fw-bold">Coins to Use (Max: {{ $maxRedeemable }})</label>
                                <input type="number" name="coins" id="redeemCoinsInput" class="form-control fw-bold" min="1" max="{{ $maxRedeemable }}" value="{{ $maxRedeemable }}" required>
                                <div class="form-text small text-success fw-semibold" id="redeemValuePreview">
                                    Fee Deduction Value: ₹{{ number_format($maxRedeemable * $coinRate, 2) }}
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold rounded-2">
                                <i class="fa-solid fa-check-circle me-1"></i> Redeem Coins Now
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info small mb-0">Your pending fee due is below 1 Coin value.</div>
                    @endif
                @elseif($totalDues <= 0)
                    <div class="alert alert-success small mb-0">
                        <i class="fa-solid fa-circle-check me-1"></i> Your course fee is fully paid! Your Coins remain safely in your wallet.
                    </div>
                @else
                    <div class="alert alert-secondary small mb-0">
                        Earn Skill Coins when paying fees at your Authorized Academy counter or through academic rewards.
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Earn / Use History Ledger -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Coin Earn &amp; Use History
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('student.coins') }}" class="btn {{ !$typeFilter ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
                        <a href="{{ route('student.coins', ['type' => 'earn']) }}" class="btn {{ $typeFilter === 'earn' ? 'btn-success' : 'btn-outline-secondary' }}">Earned</a>
                        <a href="{{ route('student.coins', ['type' => 'use']) }}" class="btn {{ $typeFilter === 'use' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">Used</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Date</th>
                                <th>Type</th>
                                <th>Reason / Activity</th>
                                <th>Reference</th>
                                <th class="text-end">Coins</th>
                                <th class="text-end">Value (₹)</th>
                                <th class="text-end pe-3">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $txn)
                            <tr>
                                <td class="ps-3 text-nowrap text-muted">{{ $txn->created_at?->format('d M Y, h:i A') }}</td>
                                <td>
                                    @if($txn->type === 'earn')
                                        <span class="badge bg-success-subtle text-success text-uppercase">Earned</span>
                                    @else
                                        <span class="badge bg-warning text-dark text-uppercase">Used</span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-dark">{{ $txn->reason }}</td>
                                <td class="font-monospace text-muted">{{ $txn->reference_no ?? '-' }}</td>
                                <td class="text-end fw-bold {{ $txn->type === 'earn' ? 'text-success' : 'text-danger' }}">
                                    {{ $txn->type === 'earn' ? '+' : '-' }}{{ number_format($txn->coins) }}
                                </td>
                                <td class="text-end fw-semibold">₹{{ number_format((float)$txn->rupee_value, 2) }}</td>
                                <td class="text-end pe-3 fw-bold">{{ number_format($txn->balance_after) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No coin earn or use transactions recorded yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($transactions->hasPages())
                    <div class="p-3 border-top">{{ $transactions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('redeemCoinsInput');
    const preview = document.getElementById('redeemValuePreview');
    const rate = {{ (float) $coinRate }};
    if (input && preview) {
        input.addEventListener('input', function () {
            const val = Math.max(0, parseInt(this.value || '0', 10)) * rate;
            preview.textContent = 'Fee Deduction Value: ₹' + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
    }
});
</script>
@endsection
