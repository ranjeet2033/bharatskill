@extends('layouts.student')

@section('title', 'Digital Student ID Card - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
@php
    $centre = $student->centre;
@endphp
<div class="container-fluid px-0">
    <!-- Action Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 no-print gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-id-card text-primary me-2"></i> Official Student Identity Card
            </h4>
            <div class="text-muted small">Standard CR80 portrait credential issued by <strong>{{ $centre->centre_name ?? 'Authorized Study Centre' }}</strong></div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary rounded-2 px-4 btn-sm fw-bold shadow-sm" style="background-color: #0B3D91; border-color: #0B3D91;">
                <i class="fa-solid fa-print me-1"></i> Print / Save PDF
            </button>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary rounded-2 px-3 btn-sm fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    @php
        $availableAdmissions = isset($admissions) && $admissions->count() ? $admissions : $student->admissions;
    @endphp

    @if($availableAdmissions && $availableAdmissions->count() > 1)
    <div class="card border-0 shadow-sm mb-4 no-print bg-white rounded-3">
        <div class="card-body p-2 d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-bold text-dark me-1"><i class="fa-solid fa-layer-group text-primary me-1"></i>Switch Course ID Card:</span>
            @foreach($availableAdmissions as $adm)
                @php $isSelected = ($admission && $admission->id == $adm->id); @endphp
                <a href="{{ route('student.id-card', ['admission_id' => $adm->id]) }}"
                   class="btn btn-sm {{ $isSelected ? 'btn-primary fw-bold text-white shadow-sm' : 'btn-outline-secondary' }} rounded-pill px-3 py-1 text-decoration-none">
                    <i class="fa-solid fa-graduation-cap me-1"></i>
                    {{ $adm->course?->course_name ?? 'Course #' . $adm->id }}
                    <span class="badge {{ $isSelected ? 'bg-light text-primary' : 'bg-secondary' }} ms-1 font-monospace">{{ $adm->admission_no }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="py-3">
        @include('partials.documents.student_id_card_template', [
            'student'     => $student,
            'centre'      => $centre,
            'admission'   => $admission,
            'previewMode' => 'published',
        ])
    </div>
</div>
@endsection
