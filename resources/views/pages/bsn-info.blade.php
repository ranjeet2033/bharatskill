@extends('layouts.app')

@section('title', $pageTitle . ' | BHARAT SKILLNOVA')

@section('content')
<section class="dce-page-banner">
    <div class="container">
        <span class="badge rounded-pill px-3 py-1.5 mb-2" style="background:rgba(255,138,0,0.2);color:#FFB74D;">
            {{ $badge ?? 'Bharat SkillNova' }}
        </span>
        <h1>{{ $pageTitle }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb dce-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-4 py-lg-5">
    <div class="container" style="max-width: 960px;">
        <p class="lead text-muted mb-4" style="font-size: 1rem;">{{ $pageSubtitle }}</p>

        <div class="row g-3 mb-4">
            @foreach($sections as [$heading, $body])
                <div class="col-12">
                    <div class="bg-white rounded-4 p-4 shadow-sm border">
                        <h2 class="h6 fw-bold mb-2" style="color:#0B3D91;">
                            <i class="fa-solid fa-circle-check text-success me-2"></i>{{ $heading }}
                        </h2>
                        <p class="small text-secondary mb-0" style="line-height: 1.7;">{{ $body }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @if(!empty($ctaLabel) && !empty($ctaUrl))
            <a href="{{ $ctaUrl }}" class="btn bsn-btn-primary-pill px-4 py-2">{{ $ctaLabel }} &rarr;</a>
        @endif
    </div>
</section>
@endsection
