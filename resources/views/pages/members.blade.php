@extends('layouts.app')

@section('title', 'Corporate Members | ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))

@section('content')
    <div class="dce-page-banner">
        <div class="container">
            <h1>Corporate Board & Advisory Members</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb dce-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Corporate Members</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill uppercase mb-2">Governance</span>
                <h2 class="fw-extrabold display-6">Board of Directors & Senior Management</h2>
                <p class="text-muted">Experienced educators, technocrats, and social administrators steering our mission forward.</p>
            </div>

            @php
                $defaultMembers = [
                    ['name' => 'Er. Rajesh Kumar',   'role' => 'Managing Director',           'bio' => 'Senior IT Consultant & Pioneer of grassroots vocational education networks in North India.', 'color' => 'primary', 'icon' => 'fa-user-tie'],
                    ['name' => 'Dr. S. K. Pathak',   'role' => 'Director - Academic Affairs', 'bio' => 'Former University Dean overseeing standardized curriculum, examinations, and board grading.', 'color' => 'info', 'icon' => 'fa-user-doctor'],
                    ['name' => 'Smt. Vandana Singh', 'role' => 'Head - Franchise Relations',  'bio' => 'Directing affiliate onboarding, compliance auditing, and centre growth enablement.', 'color' => 'success', 'icon' => 'fa-user-gear'],
                    ['name' => 'Sri Amit Verma',     'role' => 'Controller of Examinations',  'bio' => 'Overseeing national digital examination schedules, marks approvals, and anti-counterfeit QR security.', 'color' => 'warning', 'icon' => 'fa-user-shield'],
                ];
                $members = $defaultMembers;
                if (!empty($instituteSettings['corporate_members'])) {
                    $decoded = json_decode($instituteSettings['corporate_members'], true);
                    if (is_array($decoded) && count($decoded) > 0) {
                        $members = $decoded;
                    }
                }
            @endphp

            <div class="row g-4">
                @foreach($members as $m)
                    @php
                        $c = $m['color'] ?? 'primary';
                        $txtClass = $c === 'warning' ? 'text-dark' : 'text-white';
                        $roleClass = $c === 'warning' ? 'text-dark' : "text-{$c}";
                    @endphp
                    <div class="col-lg-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                            <div class="rounded-circle mx-auto mb-3 bg-{{ $c }} {{ $txtClass }} d-flex align-items-center justify-content-center" style="width:100px; height:100px; font-size: 2.5rem;">
                                <i class="fa-solid {{ $m['icon'] ?? 'fa-user-tie' }}"></i>
                            </div>
                            <h5 class="fw-bold mb-1">{{ $m['name'] }}</h5>
                            <small class="{{ $roleClass }} fw-bold mb-2 d-block">{{ $m['role'] }}</small>
                            <p class="text-muted small mb-0">{{ $m['bio'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
