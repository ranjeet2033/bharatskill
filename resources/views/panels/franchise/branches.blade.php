@extends('layouts.admin')

@section('title', 'Assigned Branches - Franchise Owner Panel')

@section('content')
<div class="bsn-page-heading">
    <div>
        <div class="bsn-console-badge"><span class="bsn-online-dot"></span> FRANCHISE OWNER PANEL</div>
        <h1 class="h3 fw-bold mb-1">Assigned Branches &amp; Affiliation</h1>
        <p class="text-muted small mb-0">Centres owned or managed under your franchise account</p>
    </div>
    <a href="{{ route('franchise-owner.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Owner Dashboard</a>
</div>

<div class="bsn-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Centre Code</th>
                    <th>Academy Name</th>
                    <th>City</th>
                    <th>Students</th>
                    <th>Admissions</th>
                    <th>Valid Upto</th>
                    <th>Status</th>
                    <th class="text-end">View</th>
                </tr>
            </thead>
            <tbody>
                @forelse($centres as $c)
                <tr>
                    <td class="font-monospace fw-bold">{{ $c->centre_code }}</td>
                    <td class="fw-semibold">{{ $c->centre_name }}</td>
                    <td>{{ $c->city }}</td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $c->students_count ?? 0 }}</span></td>
                    <td><span class="badge bg-info-subtle text-info">{{ $c->admissions_count ?? 0 }}</span></td>
                    <td>{{ $c->valid_upto ? $c->valid_upto->format('d M Y') : 'N/A' }}</td>
                    <td><span class="badge {{ $c->status === 'active' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($c->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('franchise-owner.dashboard', ['centre_id' => $c->id]) }}" class="btn btn-sm btn-outline-primary">Select Branch</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No branches assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
