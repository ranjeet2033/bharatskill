@extends('layouts.admin')

@section('title', 'Branch Fees & Receipts - Franchise Owner Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FRANCHISE OWNER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Fees &amp; Receipts</h1>
        <p class="text-muted small mb-0">{{ $centre->centre_name ?? 'Branch' }} &bull; Total Collected: <strong class="text-success">₹{{ number_format($totalCollected, 2) }}</strong></p>
    </div>
    <a href="{{ route('franchise-owner.dashboard', ['centre_id' => $centre?->id]) }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Owner Dashboard</a>
</div>

<div class="bsn-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Receipt No</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Mode</th>
                    <th>Date</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td class="font-monospace fw-bold">{{ $p->receipt_no }}</td>
                    <td class="fw-semibold">{{ $p->student?->full_name ?? 'Student' }}</td>
                    <td>{{ $p->admission?->course?->course_name ?? 'Course' }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ strtoupper($p->payment_mode ?? 'cash') }}</span></td>
                    <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d M Y') : '-' }}</td>
                    <td class="text-end fw-bold text-success">₹{{ number_format((float)$p->amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No fee payments recorded for this branch yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments instanceof \Illuminate\Pagination\AbstractPaginator && $payments->hasPages())
        <div class="p-3">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
