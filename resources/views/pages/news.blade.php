@extends('layouts.app')

@section('title', 'News & Announcements | BHARAT SKILLNOVA')

@section('content')
<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <h1 class="h2 fw-bold mb-1" style="color:#0B3D91;">News &amp; Announcements</h1>
        <p class="text-muted mb-4">Latest exam schedules, scholarship updates, and official circulars.</p>
        <div class="d-grid gap-3">
            @forelse($notices as $notice)
                <div class="bg-white rounded-4 p-4 shadow-sm border">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-primary-subtle text-primary">{{ $notice->category ?? 'Notice' }}</span>
                        <small class="text-muted">{{ $notice->created_at?->format('d M Y') }}</small>
                    </div>
                    <h2 class="h6 fw-bold mb-1">{{ $notice->title }}</h2>
                    <p class="small text-secondary mb-0">{{ $notice->description }}</p>
                </div>
            @empty
                <div class="bg-white rounded-4 p-5 text-center border text-muted">No announcements published yet.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $notices->links() }}</div>
    </div>
</section>
@endsection
