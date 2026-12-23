@extends('layouts.app')

@section('title', 'Frequently Asked Questions | BHARAT SKILLNOVA')

@section('content')
<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <div class="text-center mb-4">
            <h1 class="h2 fw-bold" style="color:#0B3D91;">Frequently Asked Questions</h1>
            <p class="text-muted">Answers for Students, Academy Owners, and Franchise Partners.</p>
        </div>
        <div class="accordion shadow-sm rounded-4 overflow-hidden" id="bsnFaqAcc">
            @php
                $faqs = [
                    ['Can I attempt free mock tests without registration?', 'Yes! On our Study & Mock Test portal, click "Continue as Guest Login" to attempt free mock tests and daily quizzes without any registration, OTP, or password.'],
                    ['How does academy-wise data isolation work?', 'Every authorised academy sees only its own students, fees, study materials, and reports. Students only see materials from their own academy and enrolled courses.'],
                    ['How can I verify a Bharat SkillNova certificate?', 'Visit Certificate Verification and enter the unique Certificate Number or scan the QR code printed on the certificate or marksheet.'],
                    ['How do I apply for a Bharat SkillNova Franchise?', 'Click "Apply for Franchise" in the top menu, submit your academy details and documents, and track your application status online through approval and centre activation.'],
                ];
            @endphp
            @foreach($faqs as $i => [$q, $a])
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $q }}</button>
                    </h2>
                    <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#bsnFaqAcc">
                        <div class="accordion-body text-secondary small">{{ $a }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
