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
