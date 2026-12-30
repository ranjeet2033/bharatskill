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
                        <label for="paymentModeSelect" class="form-label small fw-bold">Payment Mode <span class="text-danger">*</span></label>
                        <select id="paymentModeSelect" name="payment_mode" class="form-select" required>
                            <option value="upi" {{ old('payment_mode', !empty($adminQrCode) ? 'upi' : 'cash') === 'upi' ? 'selected' : '' }}>Official QR Code / UPI Transfer</option>
                            <option value="cash" {{ old('payment_mode', empty($adminQrCode) ? 'cash' : '') === 'cash' ? 'selected' : '' }}>Cash Handover / Head Office Cash</option>
                            <option value="bank_transfer" {{ old('payment_mode') === 'bank_transfer' ? 'selected' : '' }}>Bank Cash Deposit / NEFT / IMPS</option>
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

        <div class="card border-0 shadow-sm bg-white p-4 mb-3 text-center" style="border-radius:10px; border-top: 3px solid #0F9D58 !important;">
            <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-qrcode text-primary me-2"></i>Official Franchise Payment QR</h6>
            <p class="small text-muted mb-3">Scan &amp; pay using any UPI app, then submit the UTR / Reference No. on the left.</p>
            @if(!empty($adminQrCode))
                <img src="{{ asset('storage/' . $adminQrCode) }}" alt="Super Admin Payment QR Code" class="img-thumbnail mx-auto mb-2" style="max-height: 210px; max-width: 210px;">
                <div class="small text-success fw-semibold mb-1"><i class="fa-solid fa-shield-halved me-1"></i> Super Admin Verified QR</div>
            @elseif(!empty($qrSvg))
                <div class="d-inline-block p-2 border rounded bg-white mb-2">{!! $qrSvg !!}</div>
            @endif
            <div class="small text-muted font-monospace">UPI: <strong>{{ $adminUpiId }}</strong></div>
            <div class="small text-muted">{{ $adminUpiName }}</div>
        </div>

        @if(!empty($razorpayEnabled))
            <div class="card border-0 shadow-sm bg-white p-4 mb-3" style="border-radius:10px; border-top: 3px solid #FF8A00 !important;">
                <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-bolt text-warning me-2"></i>Instant Online Payment (Razorpay)</h6>
                <p class="small text-muted mb-3">Razorpay is enabled ({{ !empty($isSandbox) ? 'Sandbox' : 'Live' }} Mode). Pay online to credit Coins automatically.</p>

                @if(session('online_order'))
                    @php
                        $onlineOrder = session('online_order');
                        $isRzpOrder = !empty($onlineOrder['key_id']) && str_starts_with($onlineOrder['key_id'], 'rzp_');
                    @endphp
                    <div id="onlineOrderCheckoutCard" class="p-3 rounded-3 border border-warning bg-warning-subtle mb-3">
                        <div class="small fw-bold text-dark mb-1">Order Ready: <span class="font-monospace">{{ $onlineOrder['order_id'] }}</span></div>
                        <div class="small text-muted mb-2">Amount: <strong class="text-dark">₹{{ number_format((float) $onlineOrder['amount'], 2) }}</strong></div>

                        <form id="rzpWalletVerifyForm" method="POST" action="{{ route('centre.wallet.recharge.verify') }}" class="d-none">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $onlineOrder['order_id'] }}">
                            <input type="hidden" name="gateway_payment_id" id="rzp_wallet_payment_id">
                            <input type="hidden" name="gateway_signature" id="rzp_wallet_signature">
                        </form>

                        @if($isRzpOrder)
                            <button type="button" id="btnRzpWalletCheckout" class="btn btn-primary btn-sm w-100 fw-bold mb-2">
                                <i class="fa-solid fa-lock me-1"></i> Open Razorpay Checkout (₹{{ number_format((float) $onlineOrder['amount'], 2) }})
                            </button>
                            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                            <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const btn = document.getElementById('btnRzpWalletCheckout');
                                const openRzp = function () {
                                    if (typeof Razorpay === 'undefined') return;
                                    const rzp = new Razorpay({
                                        key: @json($onlineOrder['key_id']),
                                        amount: {{ (int) ($onlineOrder['amount_paise'] ?? round(((float) $onlineOrder['amount']) * 100)) }},
                                        currency: 'INR',
                                        name: @json($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'),
                                        description: 'Academy Coin Wallet Recharge',
                                        order_id: @json($onlineOrder['order_id']),
                                        prefill: {
                                            name: @json($centre->director_name ?? $centre->centre_name),
                                            email: @json($centre->email ?? ''),
                                            contact: @json($centre->mobile ?? '')
                                        },
                                        theme: { color: '#0B3D91' },
                                        handler: function (response) {
                                            document.getElementById('rzp_wallet_payment_id').value = response.razorpay_payment_id;
                                            document.getElementById('rzp_wallet_signature').value = response.razorpay_signature;
                                            document.getElementById('rzpWalletVerifyForm').submit();
                                        }
                                    });
                                    rzp.open();
                                };
                                btn?.addEventListener('click', openRzp);
                                openRzp();
                            });
                            </script>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('centre.wallet.recharge.initiate') }}">
                    @csrf
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text">₹</span>
                        <input type="number" name="amount" class="form-control fw-bold" min="100" value="{{ session('online_order')['amount'] ?? 1000 }}" required>
                    </div>
                    <input type="hidden" name="payment_method" value="UPI">
                    <button type="submit" class="btn btn-warning text-dark btn-sm w-100 fw-bold">
                        <i class="fa-solid fa-credit-card me-1"></i> Pay via Razorpay
                    </button>
                </form>
            </div>
        @endif

        <div class="card border-0 shadow-sm bg-white p-4" style="border-radius:10px;">
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-circle-info text-primary me-1"></i> How Coins Work</h6>
            <ul class="small text-muted ps-3 mb-0 d-grid gap-2">
                <li><strong>QR / Cash Settlement:</strong> Scan Super Admin's Payment QR or pay Cash at Head Office.</li>
                <li><strong>Approval &amp; History:</strong> Every franchise payment is logged in Payment History and credited upon verification.</li>
                <li><strong>1 Coin = ₹{{ number_format($coinRate ?? 1, 0) }}:</strong> 100% transparent Coin ledger.</li>
            </ul>
        </div>
    </div>
</div>

@if(isset($recentTransactions) && $recentTransactions->isNotEmpty())
<div class="card border-0 shadow-sm bg-white mt-4 overflow-hidden" style="border-radius:10px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Recent Franchise Payment History</h6>
        <a href="{{ route('centre.wallet.index') }}" class="small fw-semibold text-decoration-none">Full Ledger &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Date</th>
                    <th>Reference / UTR</th>
                    <th>Mode</th>
                    <th>Amount / Coins</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $t)
                <tr>
                    <td class="ps-3 text-muted">{{ $t->created_at?->format('d M Y, h:i A') }}</td>
                    <td class="font-monospace fw-bold">{{ $t->reference_no }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ strtoupper($t->payment_mode ?? 'cash') }}</span></td>
                    <td class="fw-bold {{ $t->type === 'credit' ? 'text-success' : 'text-danger' }}">{{ $t->type === 'credit' ? '+' : '-' }}{{ number_format((float)$t->amount, 0) }} Coins</td>
                    <td><span class="badge {{ $t->status === 'approved' ? 'bg-success' : ($t->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ ucfirst($t->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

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
