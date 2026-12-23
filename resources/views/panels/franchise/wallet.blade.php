@extends('layouts.admin')

@section('title', 'Franchise Coin Ledger - Franchise Owner Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FRANCHISE OWNER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Franchise Coin &amp; Cash Ledger</h1>
        <p class="text-muted small mb-0">{{ $centre->centre_name ?? 'Branch' }} &bull; Current Balance: <strong class="text-warning">{{ number_format((float)($wallet?->balance ?? 0), 0) }} Coins</strong></p>
    </div>
    <a href="{{ route('franchise-owner.dashboard', ['centre_id' => $centre?->id]) }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Owner Dashboard</a>
</div>

<div class="bsn-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Mode</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Coins</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $txn)
                <tr>
                    <td class="font-monospace fw-bold">#{{ $txn->reference_no }}</td>
                    <td><span class="badge {{ $txn->type === 'credit' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">{{ ucfirst($txn->type) }}</span></td>
                    <td>{{ strtoupper($txn->payment_mode ?? 'cash') }}</td>
                    <td>{{ $txn->created_at?->format('d M Y') }}</td>
                    <td><span class="badge {{ $txn->status === 'approved' ? 'bg-success' : ($txn->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ ucfirst($txn->status) }}</span></td>
                    <td class="text-end fw-bold {{ $txn->type === 'credit' ? 'text-success' : 'text-danger' }}">{{ $txn->type === 'credit' ? '+' : '-' }}{{ number_format((float)$txn->amount, 0) }} Coins</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No coin ledger transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions instanceof \Illuminate\Pagination\AbstractPaginator && $transactions->hasPages())
        <div class="p-3">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
