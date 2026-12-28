@extends($layout)

@section('title', 'Study Notes / PDF Library - Bharat SkillNova')

@section('content')
<div class="container-fluid py-3 py-lg-4 px-3 px-lg-4" style="max-width: 1380px;">
    <!-- Top Header Strip (Matches Reference Mockup) -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <nav aria-label="breadcrumb" class="small mb-1">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('study.index') }}" class="text-decoration-none">Study Portal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Study Notes / PDF Library</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-1" style="font-family:'Poppins',sans-serif; color:#0B3D91;">
                Course <span style="color:#FF8A00;">List</span> &amp; PDF Library
            </h2>
            <p class="text-muted small mb-0">Access your study material PDFs securely with Google Drive PDF Viewer.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if(!$isRegistered)
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-semibold">
                    <i class="fa-solid fa-lock text-warning me-1"></i> Guest View (Login Required)
                </span>
            @elseif($isFeePaid)
                <span class="badge rounded-pill px-3 py-2 fw-bold text-white" style="background:#0F9D58;">
                    <i class="fa-solid fa-circle-check me-1"></i> Fee Paid
                </span>
            @else
                <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Fee Pending / Due
                </span>
            @endif

            <div class="d-inline-flex align-items-center gap-2 bg-white border rounded-3 shadow-sm px-3 py-2">
                <i class="fa-brands fa-google-drive fs-5" style="color:#0F9D58;"></i>
                <div class="lh-1">
                    <div class="fw-bold text-dark" style="font-size:0.78rem;">Google Drive</div>
                    <div class="small" style="font-size:0.68rem; color:#0F9D58;">PDF Viewer &bull; Enabled</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
            <i class="fa-solid fa-circle-exclamation fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
            <i class="fa-solid fa-circle-check fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- Search & Course Filter Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
        <div class="card-body p-2.5 p-md-3">
            <form method="GET" action="{{ route('study.pdf-library.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="Search notes, PDFs, subjects...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="course_id" class="form-select form-select-sm">
                        <option value="">All Courses</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm text-white fw-bold flex-grow-1" style="background:#0B3D91;">Filter</button>
                    <a href="{{ route('study.pdf-library.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @php
        $firstPdf = $pdfs->first();
    @endphp

    <!-- Split-Screen Layout: Left Course PDF List + Right Secure Viewer Panel -->
    <div class="row g-3 mb-4">
        <!-- LEFT COLUMN: PDF List -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 d-flex flex-column">
                <div class="card-header bg-white border-bottom py-3 px-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark" style="font-family:'Poppins',sans-serif;">Course List</span>
                    <span class="small fw-semibold" style="color:#0B3D91;">{{ $pdfs->total() }} PDFs</span>
                </div>

                <div class="card-body p-2.5 d-flex flex-column gap-2" style="max-height: 540px; overflow-y: auto;">
                    @forelse($pdfs as $idx => $pdf)
                        @php
                            $isGuestAllowed = $pdf->isGuestAccessible();
                            $isUnlocked = $isGuestAllowed || in_array($pdf->id, $unlockedIds, true);
                            $isPaidPdf = (float) $pdf->price > 0;
                            $isPurchased = !$isPaidPdf || in_array($pdf->id, $purchasedIds ?? [], true);
                        @endphp
                        <div class="border rounded-3 p-2.5 pdf-list-item {{ $idx === 0 ? 'active-item' : '' }}"
                             data-pdf-id="{{ $pdf->id }}"
                             data-pdf-title="{{ $pdf->title }}"
                             data-pdf-course="{{ $pdf->course?->course_name ?? 'All Courses' }}"
                             data-pdf-subject="{{ $pdf->subject_name ?? '' }}"
                             data-pdf-chapter="{{ $pdf->chapter_name ?? '' }}"
                             data-pdf-price="{{ (float) $pdf->price }}"
                             data-pdf-guest="{{ $isGuestAllowed ? '1' : '0' }}"
                             data-pdf-purchased="{{ $isPurchased ? '1' : '0' }}"
                             data-pdf-unlocked="{{ $isUnlocked ? '1' : '0' }}"
                             data-pdf-view-url="{{ $isUnlocked ? route('study.pdf-library.view', $pdf->id) : '' }}"
                             onclick="selectPdfItem(this)"
                             style="cursor:pointer; transition:all .15s;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold" style="width:42px; height:48px; background:#dc2626; font-size:0.65rem;">
                                    <div class="text-center lh-1">
                                        <i class="fa-solid fa-file-pdf fs-6 d-block mb-1"></i>PDF
                                    </div>
                                </div>
                                <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                                    <div class="fw-bold text-dark small text-truncate" title="{{ $pdf->title }}">{{ $pdf->title }}</div>
                                    <div class="text-muted text-truncate" style="font-size:0.72rem;">
                                        {{ $pdf->course?->course_name ?? 'All Courses' }}
                                        @if($pdf->chapter_name) &bull; {{ $pdf->chapter_name }} @endif
                                    </div>
                                    <div class="mt-1 d-flex flex-wrap gap-1 align-items-center">
                                        @if($isPaidPdf)
                                            <span class="badge rounded-pill px-2 py-0.5 fw-bold" style="font-size:0.65rem; background:#0B3D91; color:#fff;">
                                                ₹{{ number_format((float) $pdf->price, 0) }}
                                            </span>
                                        @elseif($isGuestAllowed)
                                            <span class="badge rounded-pill px-2 py-0.5 fw-bold" style="font-size:0.65rem; background:#0F9D58; color:#fff;">
                                                GUEST FREE
                                            </span>
                                        @else
                                            <span class="badge bg-info-subtle text-primary rounded-pill px-2 py-0.5" style="font-size:0.65rem;">
                                                FREE
                                            </span>
                                        @endif
                                        @if($isUnlocked)
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0.5" style="font-size:0.68rem;">
                                                <i class="fa-solid fa-lock-open me-1"></i> Unlocked
                                            </span>
                                        @elseif(!$isPurchased)
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-0.5" style="font-size:0.68rem;">
                                                <i class="fa-solid fa-cart-shopping me-1"></i> Buy to Unlock
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-0.5" style="font-size:0.68rem;">
                                                <i class="fa-solid fa-lock text-warning me-1"></i> Locked
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    @if($isUnlocked)
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white" style="width:32px;height:32px;background:#0F9D58;">
                                            <i class="fa-solid fa-lock-open small"></i>
                                        </span>
                                    @else
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:32px;height:32px;background:#fef3c7;color:#FF8A00;">
                                            <i class="fa-solid fa-lock small"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted small">
                            <i class="fa-solid fa-file-pdf fa-2x opacity-25 mb-2"></i>
                            <div>No Study PDFs available yet.</div>
                        </div>
                    @endforelse
                </div>

                <div class="card-footer bg-light border-top p-2.5 rounded-bottom-4">
                    <div class="d-flex align-items-center gap-2 small text-muted" style="font-size:0.74rem;">
                        <i class="fa-solid fa-shield-halved" style="color:#0B3D91;"></i>
                        <span>Only registered students who have paid fees can open PDFs.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Inline Protected PDF Viewer Panel -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100" style="min-height: 540px; background:#f1f5f9;">
                <!-- Viewer Header Bar -->
                <div class="d-flex align-items-center justify-content-between px-3 py-2.5 text-white" style="background:#0B3D91; border-bottom:3px solid #FF8A00;">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <i class="fa-brands fa-google-drive text-warning"></i>
                        <span class="fw-bold small text-truncate" id="panelPdfTitle">
                            {{ $firstPdf?->title ?? 'Select a Study PDF' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="badge rounded-pill" style="background:#0F9D58; font-size:0.7rem;">
                            <i class="fa-solid fa-shield-halved me-1"></i> View Only
                        </span>
                    </div>
                </div>

                <!-- Viewer Body -->
                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-center flex-grow-1" id="viewerStageBody">
                    @if(!$firstPdf)
                        <div class="text-center text-muted py-5">
                            <i class="fa-solid fa-book-open fa-3x opacity-25 mb-3"></i>
                            <h6 class="fw-bold text-dark">No PDF Selected</h6>
                            <p class="small mb-0">Study notes PDFs will appear here once published.</p>
                        </div>
                    @else
                        <!-- Guest View Card (Shown when not registered AND selected PDF is NOT guest-allowed) -->
                        <div class="bg-white rounded-4 shadow p-4 p-md-5 text-center {{ !$isRegistered && !$firstPdf->isGuestAccessible() ? '' : 'd-none' }}" id="guestLockCard" style="max-width: 440px; width:100%;">
                            <span class="badge rounded-pill px-3 py-1 fw-bold mb-2" style="background:#fef3c7; color:#FF8A00;" id="guestLockBadge">{{ (float) $firstPdf->price > 0 ? 'PAID PDF • ₹' . number_format((float) $firstPdf->price, 0) : 'PROTECTED PDF' }}</span>
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:68px;height:68px;background:#eff6ff;color:#0B3D91;">
                                <i class="fa-solid fa-lock fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-2" style="color:#0B3D91; font-family:'Poppins',sans-serif;" id="guestLockTitle">{{ (float) $firstPdf->price > 0 ? 'Paid Study PDF — Login Required' : 'Registered Students Only' }}</h5>
                            <p class="small text-muted mb-3" id="guestLockDesc">Please login with your Registered Student account to open Study Notes PDFs.</p>
                            <a href="{{ route('study.login') }}" class="btn text-white fw-bold w-100 rounded-3" style="background:#0B3D91;">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Student Login &rarr;
                            </a>
                        </div>

                        <!-- Registered + Fee Pending Card -->
                        <div class="bg-white rounded-4 shadow p-4 p-md-5 text-center {{ $isRegistered && !$isFeePaid && !$firstPdf->isGuestAccessible() ? '' : 'd-none' }}" id="feePendingCard" style="max-width: 440px; width:100%;">
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-bold mb-2">FEE PENDING / DUE</span>
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center bg-danger-subtle text-danger" style="width:68px;height:68px;">
                                <i class="fa-solid fa-indian-rupee-sign fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-danger mb-2" style="font-family:'Poppins',sans-serif;">Fees Clearance Required</h5>
                            <p class="small text-dark fw-semibold mb-3">Please clear your fees to access study notes.</p>
                            <a href="{{ route('student.fees.pay') }}" class="btn btn-danger fw-bold w-100 rounded-3">
                                <i class="fa-solid fa-credit-card me-1"></i> Pay Fees Now &rarr;
                            </a>
                        </div>

                        <!-- Guest-Allowed OR Unlocked Direct View Card -->
                        <div class="bg-white rounded-4 shadow p-4 text-center {{ $firstPdf->isGuestAccessible() ? '' : 'd-none' }}" id="guestOpenCard" style="max-width: 440px; width:100%;">
                            <span class="badge rounded-pill px-3 py-1 fw-bold mb-2 text-white" style="background:#0F9D58;">FREE IN-PORTAL VIEW</span>
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:68px;height:68px;background:#ecfdf5;color:#0F9D58;">
                                <i class="fa-solid fa-book-open-reader fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-1" style="color:#0B3D91; font-family:'Poppins',sans-serif;" id="guestOpenTitle">{{ $firstPdf->title }}</h5>
                            <p class="small text-muted mb-3">This study PDF is open for viewing directly inside the Study Portal (download disabled).</p>
                            <a id="guestOpenBtn" href="{{ route('study.pdf-library.view', $firstPdf->id) }}" class="btn btn-lg w-100 text-white fw-bold rounded-3" style="background:#0F9D58;">
                                <i class="fa-solid fa-eye me-1"></i> View PDF in Portal &rarr;
                            </a>
                        </div>

                        @if($isRegistered && $isFeePaid)
                        <!-- Registered + Fee Paid: Inline DOB Unlock Card (same ID dobUnlockModal for compatibility) -->
                        <div class="bg-white rounded-4 shadow p-4 text-center {{ !$firstPdf->isGuestAccessible() ? '' : 'd-none' }}" id="dobUnlockModal" style="max-width: 440px; width:100%;">
                            <span class="badge rounded-pill px-3 py-1 fw-bold mb-2" style="background:#fef3c7; color:#FF8A00;">PROTECTED PDF</span>
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:68px;height:68px;background:#fff7ed;color:#0B3D91;border:2px solid #FF8A00;">
                                <i class="fa-solid fa-lock fs-2"></i>
                            </div>
                            <div class="d-flex justify-content-center align-items-center gap-2 mb-1 flex-wrap">
                                <h5 class="fw-bold mb-0" style="color:#0B3D91; font-family:'Poppins',sans-serif;">Enter Your DOB as Password</h5>
                                <span class="badge rounded-pill" style="background:#0F9D58; color:#fff;"><i class="fa-solid fa-check me-1"></i>Fee Paid</span>
                            </div>
                            <p class="small text-muted mb-2" id="inlinePdfSubtitle">{{ $firstPdf->title }}</p>
                            <p class="small text-muted mb-3">This PDF is protected for registered &amp; fee-paid students only. Please enter your Date of Birth to unlock.</p>

                            <form id="inlineDobForm" method="POST" action="{{ route('study.pdf-library.unlock', $firstPdf->id) }}">
                                @csrf
                                <div class="text-start mb-1">
                                    <label for="inlineDobInput" class="form-label small fw-bold text-dark">Date of Birth</label>
                                </div>
                                <input type="text"
                                       name="dob"
                                       id="inlineDobInput"
                                       class="form-control form-control-lg text-center fw-bold font-monospace"
                                       placeholder="DD-MM-YYYY"
                                       maxlength="10"
                                       autocomplete="off"
                                       required>
                                <div class="form-text small text-start mt-1 mb-3">
                                    e.g. <strong>15-08-2008</strong> (Format: <strong>DD-MM-YYYY</strong>)
                                </div>
                                <button type="submit" class="btn btn-lg w-100 text-white fw-bold rounded-3" style="background:#FF8A00;">
                                    <i class="fa-solid fa-lock-open me-1"></i> Unlock PDF &rarr;
                                </button>
                                <div class="small text-success fw-semibold mt-3">
                                    <i class="fa-solid fa-shield-halved me-1"></i> Your DOB is used as password &bull; Secure Access
                                </div>
                            </form>

                            <div id="inlineBuyCta" class="d-none mt-3">
                                <div class="alert alert-warning border-0 small mb-2">
                                    <i class="fa-solid fa-tag me-1"></i> This is a premium Study PDF. Complete payment to unlock with your DOB.
                                </div>
                                <button type="button" id="inlineBuyBtn" class="btn btn-lg w-100 text-white fw-bold rounded-3" style="background:#0B3D91;" onclick="buySelectedPdf()">
                                    <i class="fa-solid fa-credit-card me-1"></i> Buy PDF — ₹<span id="inlineBuyPrice">0</span>
                                </button>
                            </div>

                            <div id="inlineUnlockedCta" class="d-none mt-3">
                                <a id="inlineOpenViewerBtn" href="#" class="btn btn-lg w-100 text-white fw-bold rounded-3" style="background:#0F9D58;">
                                    <i class="fa-solid fa-eye me-1"></i> Open in Study Portal Viewer &rarr;
                                </a>
                            </div>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom 3-Step Flow Strip (Matches Reference Mockup) -->
    <div class="row g-3 mb-2">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:44px;height:44px;background:#0B3D91;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <div class="fw-bold small text-dark">1. Registered &amp; Fee Paid Only</div>
                    <div class="text-muted" style="font-size:0.75rem;">Only verified students with Fee Paid status can open PDFs.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:44px;height:44px;background:#FF8A00;">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
                <div>
                    <div class="fw-bold small text-dark">2. Enter DOB as Password</div>
                    <div class="text-muted" style="font-size:0.75rem;">Enter your Date of Birth (DD-MM-YYYY) to unlock securely.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:44px;height:44px;background:#0F9D58;">
                    <i class="fa-brands fa-google-drive"></i>
                </div>
                <div>
                    <div class="fw-bold small text-dark">3. View in Google Drive PDF Viewer</div>
                    <div class="text-muted" style="font-size:0.75rem;">PDF opens inside the portal with watermark. No download needed.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $pdfs->links() }}</div>
</div>

<style>
    .pdf-list-item:hover { border-color: #0B3D91 !important; background: #f8fafc; }
    .pdf-list-item.active-item { border-color: #0B3D91 !important; background: #eff6ff !important; box-shadow: 0 0 0 1px #0B3D91; }
</style>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let currentSelectedPdfId = {{ $firstPdf?->id ?? 0 }};
const isRegUser = {{ $isRegistered ? 'true' : 'false' }};
const isFeePaidUser = {{ $isFeePaid ? 'true' : 'false' }};

function selectPdfItem(el) {
    document.querySelectorAll('.pdf-list-item').forEach(i => i.classList.remove('active-item'));
    el.classList.add('active-item');

    const pdfId = el.dataset.pdfId;
    currentSelectedPdfId = pdfId;
    const title = el.dataset.pdfTitle;
    const price = parseFloat(el.dataset.pdfPrice || '0');
    const isGuestAllowed = el.dataset.pdfGuest === '1';
    const purchased = el.dataset.pdfPurchased === '1';
    const unlocked = el.dataset.pdfUnlocked === '1';
    const viewUrl = el.dataset.pdfViewUrl;

    const panelTitle = document.getElementById('panelPdfTitle');
    if (panelTitle) panelTitle.textContent = title;

    const subtitle = document.getElementById('inlinePdfSubtitle');
    if (subtitle) subtitle.textContent = title;

    const guestLockCard = document.getElementById('guestLockCard');
    const feePendingCard = document.getElementById('feePendingCard');
    const guestOpenCard = document.getElementById('guestOpenCard');
    const guestOpenTitle = document.getElementById('guestOpenTitle');
    const guestOpenBtn = document.getElementById('guestOpenBtn');
    const dobModal = document.getElementById('dobUnlockModal');

    [guestLockCard, feePendingCard, guestOpenCard, dobModal].forEach(c => { if (c) c.classList.add('d-none'); });

    if (isGuestAllowed) {
        if (guestOpenCard && guestOpenBtn) {
            if (guestOpenTitle) guestOpenTitle.textContent = title;
            guestOpenBtn.href = viewUrl || ("{{ url('/study/pdf-library') }}/" + pdfId + "/view");
            guestOpenCard.classList.remove('d-none');
        }
        return;
    }

    if (!isRegUser) {
        const lockBadge = document.getElementById('guestLockBadge');
        const lockTitle = document.getElementById('guestLockTitle');
        const lockDesc = document.getElementById('guestLockDesc');
        if (price > 0) {
            if (lockBadge) lockBadge.textContent = 'PAID PDF • ₹' + price.toFixed(0);
            if (lockTitle) lockTitle.textContent = 'Paid Study PDF — Login Required';
            if (lockDesc) lockDesc.textContent = 'This is a paid Study PDF (₹' + price.toFixed(2) + '). Login with your Registered Student account to purchase and view online.';
        } else {
            if (lockBadge) lockBadge.textContent = 'PROTECTED PDF';
            if (lockTitle) lockTitle.textContent = 'Registered Students Only';
            if (lockDesc) lockDesc.textContent = 'Please login with your Registered Student account to open Study Notes PDFs.';
        }
        if (guestLockCard) guestLockCard.classList.remove('d-none');
        return;
    }

    if (!isFeePaidUser) {
        if (feePendingCard) feePendingCard.classList.remove('d-none');
        return;
    }

    if (dobModal) dobModal.classList.remove('d-none');

    const form = document.getElementById('inlineDobForm');
    const cta = document.getElementById('inlineUnlockedCta');
    const buyCta = document.getElementById('inlineBuyCta');
    const buyPrice = document.getElementById('inlineBuyPrice');
    const openBtn = document.getElementById('inlineOpenViewerBtn');

    if (form && cta && openBtn) {
        if (buyCta) buyCta.classList.add('d-none');
        if (unlocked && viewUrl) {
            form.classList.add('d-none');
            cta.classList.remove('d-none');
            openBtn.href = viewUrl;
        } else if (price > 0 && !purchased && buyCta && buyPrice) {
            form.classList.add('d-none');
            cta.classList.add('d-none');
            buyPrice.textContent = price.toFixed(2);
            buyCta.classList.remove('d-none');
        } else {
            form.classList.remove('d-none');
            cta.classList.add('d-none');
            form.action = "{{ url('/study/pdf-library') }}/" + pdfId + "/unlock";
            const input = document.getElementById('inlineDobInput');
            if (input) { input.value = ''; }
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const first = document.querySelector('.pdf-list-item.active-item');
    if (first) selectPdfItem(first);
});

async function buySelectedPdf() {
    if (!currentSelectedPdfId) return;
    const btn = document.getElementById('inlineBuyBtn');
    if (btn) btn.disabled = true;

    try {
        const res = await fetch("{{ url('/study/pdf-library') }}/" + currentSelectedPdfId + "/checkout/initiate", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        });
        const data = await res.json();
        if (!data.success) {
            alert(data.message || 'Unable to start payment.');
            return;
        }
        if (data.already_unlocked) {
            window.location.reload();
            return;
        }
        if (data.is_sandbox) {
            const vRes = await fetch("{{ url('/study/pdf-library') }}/" + currentSelectedPdfId + "/checkout/verify", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    purchase_id: data.purchase_id,
                    razorpay_order_id: data.order_id,
                    razorpay_payment_id: 'pay_sandbox_' + Date.now(),
                }),
            });
            const vData = await vRes.json();
            alert(vData.message || 'Payment completed!');
            window.location.reload();
            return;
        }
        const rzp = new Razorpay({
            key: data.key_id,
            amount: data.amount_paise,
            currency: data.currency,
            name: 'Bharat SkillNova',
            description: data.pdf_title,
            order_id: data.order_id,
            prefill: { name: data.student_name, email: data.student_email, contact: data.student_phone },
            handler: async function (resp) {
                const vRes = await fetch("{{ url('/study/pdf-library') }}/" + currentSelectedPdfId + "/checkout/verify", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        purchase_id: data.purchase_id,
                        razorpay_order_id: resp.razorpay_order_id,
                        razorpay_payment_id: resp.razorpay_payment_id,
                        razorpay_signature: resp.razorpay_signature,
                    }),
                });
                const vData = await vRes.json();
                alert(vData.message || 'Payment verified!');
                window.location.reload();
            },
        });
        rzp.open();
    } catch (e) {
        alert('Payment error. Please try again.');
    } finally {
        if (btn) btn.disabled = false;
    }
}
</script>
@endsection
