@extends('layouts.app')

@section('title', $policyTitle . ' | BHARAT SKILLNOVA')

@section('content')
<section class="dce-page-banner">
    <div class="container">
        <span class="badge rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,138,0,0.2);color:#FFB74D;">
            DPDP Act 2023 &amp; Compliance
        </span>
        <h1>{{ $policyTitle }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb dce-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $policyTitle }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-4 py-lg-5">
    <div class="container" style="max-width: 900px;">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
            <p class="text-muted mb-4 pb-3 border-bottom">{{ $policySubtitle }}</p>

            @if(!empty($isDpdpRoadmap))
                <div class="alert border-0 rounded-3 mb-4 p-3 p-md-4" style="background: #EFF6FF; color: #0B3D91;">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <div class="fw-bold mb-1">DPDP Act Compliance Target: May 2027</div>
                            <div class="small" style="color: #1E3A8A;">Phased updates across Privacy Notices, Consent Ledger, Data Minimization, Encrypted Storage &amp; Retention, and User Rights are scheduled ahead of May 2027.</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                            <a href="{{ route('policy.grievance') }}" class="btn btn-sm btn-primary rounded-pill px-3">Grievance Desk</a>
                            <a href="{{ route('policy.data-deletion') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Data Rights Form</a>
                        </div>
                    </div>
                </div>
            @endif

            @foreach($policyBody as [$heading, $text])
                <div class="mb-4">
                    <h2 class="h5 fw-bold mb-2" style="color:#0B3D91;">{{ $heading }}</h2>
                    <p class="text-secondary mb-0" style="line-height: 1.75;">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
