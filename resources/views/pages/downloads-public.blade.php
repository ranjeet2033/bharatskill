@extends('layouts.app')

@section('title', 'Public Downloads & Prospectus | BHARAT SKILLNOVA')

@section('content')
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background:rgba(11,61,145,0.1);color:#0B3D91;">Resources</span>
        <h1 class="h2 fw-bold mb-1" style="color:#0B3D91;">Downloads &amp; Official Forms</h1>
        <p class="text-muted mb-4">Prospectus, syllabi, and public forms for students and academies.</p>

        <div class="d-grid gap-3">
            @forelse($downloads as $item)
                <div class="bg-white rounded-4 p-4 shadow-sm border d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="fw-bold">{{ $item->title }}</div>
                        <div class="small text-muted">{{ $item->description ?? 'Official Bharat SkillNova resource' }}</div>
                    </div>
                    @if(!empty($item->file_path))
                        <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="btn btn-sm bsn-btn-primary-pill px-3">Download &darr;</a>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-4 p-5 text-center border text-muted">
                    No public downloads uploaded yet. Registered students and academies can access private study materials inside their portals.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
