@php
    $mode = ($previewMode ?? 'published') === 'draft' ? 'draft' : 'published';
    $cfg = $designConfig ?? \App\Http\Controllers\Admin\AdminIdCardDesignController::getDesignConfig($mode);

    $idPrimary = $cfg['primary'] ?? '#0d2238';
    $idAccent = $cfg['accent'] ?? '#8f9f1b';
    $idSecondary = $cfg['secondary'] ?? '#0F9D58';
    $idLayout = $cfg['layout'] ?? 'classic_wedge';
    $idHeaderLabel = $cfg['header_label'] ?? ('Authorized by: ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'));

    $franchiseLogo = $centre?->centre_logo_url ?? ($instituteSettings['logo_url'] ?? asset('images/bsn-logo.png'));
    $hoSeal = !empty($instituteSettings['seal_url']) ? $instituteSettings['seal_url'] : (!empty($centre?->seal_url) ? $centre->seal_url : null);
    $hoSignature = !empty($instituteSettings['authorized_signature_url']) ? $instituteSettings['authorized_signature_url'] : asset('images/deepak-kumar-signature.png');
    $centreSignature = !empty($centre?->director_signature_url) ? $centre->director_signature_url : $hoSignature;

    $joinDate = $admission?->admission_date ? \Carbon\Carbon::parse($admission->admission_date)->format('d-m-Y') : '--/--/----';
    $expiryDate = $student->calculated_expiry_date ? $student->calculated_expiry_date->format('d-m-Y') : now()->addYear()->format('d-m-Y');
    $dobFormatted = $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d-m-Y') : '--/--/----';
    $qrUri = $student->qr_code_data_uri ?? null;
@endphp

@once
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<style>
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        box-sizing: border-box;
    }
    .id-print-canvas {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        position: relative;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .id-card-unit {
        width: 334px;
        height: 528px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        border: 1px solid #e2e8f0;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #1e293b;
    }
    .slot-punch {
        width: 44px;
        height: 9px;
        border-radius: 5px;
        background: #e2e8f0;
        margin: 10px auto 4px auto;
        box-shadow: inset 0 1.5px 3px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
        position: relative;
        z-index: 3;
    }
    .id-tricolour-strip {
        height: 5px;
        width: 100%;
        background: linear-gradient(90deg, var(--id-accent) 0%, var(--id-accent) 33%, #ffffff 33%, #ffffff 66%, var(--id-secondary) 66%, var(--id-secondary) 100%);
        flex-shrink: 0;
    }
    .front-header {
        padding: 4px 14px 6px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 2;
    }
    .id-layout-corporate_badge .front-header-band {
        background: var(--id-primary);
        color: #ffffff;
        padding-bottom: 8px;
        border-bottom: 3px solid var(--id-accent);
    }
    .id-layout-corporate_badge .slot-punch {
        background: rgba(255, 255, 255, 0.35);
    }
    .id-layout-corporate_badge .franchise-title,
    .id-layout-corporate_badge .authorized-sub {
        color: #ffffff !important;
    }
    .id-layout-corporate_badge .franchise-address {
        color: rgba(255, 255, 255, 0.8) !important;
    }
    .id-layout-modern_tricolour .front-header-band {
        background: linear-gradient(180deg, rgba(11, 61, 145, 0.06) 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 6px;
    }
    .front-header-logo {
        width: 44px;
        height: 44px;
        object-fit: contain;
        flex-shrink: 0;
        background: #ffffff;
        border-radius: 8px;
        padding: 2px;
    }
    .front-header-info {
        flex-grow: 1;
        line-height: 1.15;
    }
    .franchise-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: var(--id-primary);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin: 0 0 2px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .franchise-address {
        font-size: 0.56rem;
        color: #64748b;
        margin: 0 0 2px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 245px;
    }
    .authorized-sub {
        font-size: 0.59rem;
        font-weight: 700;
        color: var(--id-primary);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .photo-stage {
        position: relative;
        width: 100%;
        height: 118px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }
    .wedge-left, .wedge-right {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 58px;
        height: 96px;
        pointer-events: none;
    }
    .wedge-left { left: 0; }
    .wedge-right { right: 0; }
    .hexagon-wrap {
        position: relative;
        width: 98px;
        height: 112px;
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.15));
        z-index: 2;
    }
    .hexagon-outer {
        width: 100%;
        height: 100%;
        background: var(--id-accent);
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3.5px;
    }
    .hexagon-inner {
        width: 100%;
        height: 100%;
        background: #ffffff;
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2.5px;
    }
    .hexagon-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    }
    .modern-photo-ring {
        width: 102px;
        height: 108px;
        border-radius: 16px;
        padding: 3px;
        background: linear-gradient(135deg, var(--id-primary), var(--id-accent), var(--id-secondary));
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.14);
        z-index: 2;
    }
    .modern-photo-ring img,
    .modern-photo-ring .modern-photo-fallback {
        width: 100%;
        height: 100%;
        border-radius: 13px;
        object-fit: cover;
        background: #f8fafc;
        border: 2px solid #ffffff;
    }
    .student-header-block {
        text-align: center;
        padding: 2px 14px 0 14px;
    }
    .student-name {
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin: 0;
        line-height: 1.2;
    }
    .student-role {
        display: inline-block;
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--id-primary);
        background: rgba(11, 61, 145, 0.08);
        padding: 2px 10px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-top: 3px;
    }
    .info-grid-container {
        padding: 6px 18px 4px 18px;
        display: flex;
        justify-content: center;
    }
    .info-table {
        width: 100%;
        max-width: 280px;
        border-collapse: collapse;
        font-size: 0.67rem;
        line-height: 1.38;
    }
    .info-table td {
        padding: 1.5px 0;
        vertical-align: top;
    }
    .info-label {
        width: 56px;
        font-weight: 700;
        color: #475569;
    }
    .info-colon {
        width: 10px;
        text-align: center;
        font-weight: 700;
        color: #475569;
    }
    .info-value {
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }
    .signature-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 2px 16px 6px 16px;
        gap: 8px;
    }
    .sig-block {
        flex: 1;
        text-align: center;
        min-width: 0;
    }
    .sig-script {
        height: 22px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        font-family: 'Dancing Script', cursive;
        font-size: 0.85rem;
        color: #0f172a;
        overflow: hidden;
    }
    .sig-img {
        max-height: 22px;
        max-width: 82px;
        object-fit: contain;
        mix-blend-mode: multiply;
    }
    .sig-line {
        border-top: 1px solid #334155;
        margin: 2px auto;
        width: 86%;
    }
    .sig-caption {
        font-size: 0.56rem;
        font-weight: 700;
        color: #475569;
    }
    .stamp-center {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .front-footer-bar {
        background: var(--id-primary);
        color: #ffffff;
        padding: 7px 14px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .front-footer-accent {
        position: absolute;
        right: 0;
        top: 0;
        width: 34px;
        height: 100%;
        background: var(--id-accent);
        clip-path: polygon(35% 0, 100% 0, 100% 100%, 0% 100%);
    }
    .back-top-banner {
        width: 100%;
        height: 36px;
        flex-shrink: 0;
    }
    .back-terms-box {
        padding: 4px 20px 0 20px;
        text-align: center;
    }
    .back-terms-heading {
        font-size: 0.78rem;
        font-weight: 800;
        color: var(--id-primary);
        letter-spacing: 0.5px;
        margin-bottom: 3px;
        text-transform: uppercase;
    }
    .back-terms-text {
        font-size: 0.56rem;
        line-height: 1.35;
        color: #475569;
        margin-bottom: 0;
        text-align: justify;
    }
    .back-info-box {
        padding: 6px 32px;
        display: flex;
        justify-content: center;
    }
    .back-ho-sig {
        text-align: center;
        margin: 2px auto 6px auto;
        width: 120px;
    }
    .back-qr-seal-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 22px;
        padding: 4px 20px;
    }
    .qr-frame {
        background: #ffffff;
        padding: 3px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        display: inline-block;
    }
    .qr-frame img, .qr-frame svg {
        width: 66px;
        height: 66px;
        display: block;
    }
    .back-branding {
        text-align: center;
        padding: 4px 14px 2px 14px;
    }
    .back-franchise-name {
        font-size: 0.80rem;
        font-weight: 800;
        color: var(--id-primary);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin: 0 0 1px 0;
        line-height: 1.2;
    }
    .back-authorized-by {
        font-size: 0.59rem;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
        margin: 0 0 1px 0;
    }
    .back-address {
        font-size: 0.55rem;
        color: #64748b;
        margin: 0;
        line-height: 1.25;
    }
    .back-bottom-accent {
        width: 100%;
        height: 26px;
        flex-shrink: 0;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        .no-print, .no-print-toolbar, .student-header, .student-subnav, .mobile-bottom-nav, header, nav, aside, footer {
            display: none !important;
        }
        .id-print-canvas {
            gap: 18px !important;
            flex-wrap: nowrap !important;
        }
        .id-card-unit {
            box-shadow: none !important;
            border: 1px solid #94a3b8 !important;
        }
    }
</style>
@endonce

<div class="id-print-canvas id-layout-{{ $idLayout }}" style="--id-primary: {{ $idPrimary }}; --id-accent: {{ $idAccent }}; --id-secondary: {{ $idSecondary }};">

    <!-- ================= FRONT SIDE ================= -->
    <div class="id-card-unit">
        @include('partials.documents.watermark', ['width' => '160px', 'opacity' => '0.045'])

        <div class="front-header-band">
            @if($idLayout === 'modern_tricolour')
                <div class="id-tricolour-strip"></div>
            @endif
            <div class="slot-punch"></div>

            <div class="front-header">
                <img src="{{ $franchiseLogo }}" alt="{{ $centre?->centre_name ?? 'Study Centre' }}" class="front-header-logo" onerror="this.onerror=null;this.src='{{ asset('images/bsn-logo.png') }}';">
                <div class="front-header-info">
                    <h1 class="franchise-title">{{ $centre?->centre_name ?? 'BHARAT SKILLNOVA ACADEMY' }}</h1>
                    <div class="franchise-address">Address: {{ $centre?->centre_address ?? (($centre?->district?->name ? $centre->district->name . ', ' : '') . ($centre?->state?->name ?? 'India')) }}</div>
                    <div class="authorized-sub">{{ $idHeaderLabel }}</div>
                </div>
            </div>
        </div>

        <!-- Photo Stage -->
        <div class="photo-stage">
            @if($idLayout === 'classic_wedge')
                <svg class="wedge-left" viewBox="0 0 58 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="0,0 52,48 0,96" fill="{{ $idPrimary }}" />
                    <polygon points="0,14 38,48 0,82" fill="{{ $idAccent }}" />
                </svg>

                <div class="hexagon-wrap">
                    <div class="hexagon-outer">
                        <div class="hexagon-inner">
                            @if($student->photo_url)
                                <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="hexagon-photo" onerror="this.onerror=null;this.src='https://placehold.co/120x135?text=Photo';">
                            @else
                                <div class="hexagon-photo d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="fa-solid fa-user-graduate fa-2x opacity-50"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <svg class="wedge-right" viewBox="0 0 58 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="58,0 6,48 58,96" fill="{{ $idPrimary }}" />
                    <polygon points="58,14 20,48 58,82" fill="{{ $idAccent }}" />
                </svg>
            @else
                <svg class="wedge-left" viewBox="0 0 58 96" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.16;">
                    <polygon points="0,0 52,48 0,96" fill="{{ $idPrimary }}" />
                    <polygon points="0,18 34,48 0,78" fill="{{ $idAccent }}" />
                </svg>

                <div class="modern-photo-ring">
                    @if($student->photo_url)
                        <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" onerror="this.onerror=null;this.src='https://placehold.co/120x135?text=Photo';">
                    @else
                        <div class="modern-photo-fallback d-flex align-items-center justify-content-center text-muted">
                            <i class="fa-solid fa-user-graduate fa-2x opacity-50"></i>
                        </div>
                    @endif
                </div>

                <svg class="wedge-right" viewBox="0 0 58 96" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.16;">
                    <polygon points="58,0 6,48 58,96" fill="{{ $idPrimary }}" />
                    <polygon points="58,18 24,48 58,78" fill="{{ $idSecondary }}" />
                </svg>
            @endif
        </div>

        <!-- Student Name & Course -->
        <div class="student-header-block">
            <h2 class="student-name">{{ strtoupper($student->full_name) }}</h2>
            <div class="student-role">STUDENT ({{ strtoupper($admission?->course?->course_code ?? ($admission?->course?->course_name ?? 'ADCA')) }})</div>
        </div>

        <!-- Particulars Grid -->
        <div class="info-grid-container">
            <table class="info-table">
                <tbody>
                    <tr>
                        <td class="info-label">ID No</td>
                        <td class="info-colon">:</td>
                        <td class="info-value font-monospace fw-bold">{{ $student->roll_no ?? $student->registration_no }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">DOB</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $dobFormatted }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Phone</td>
                        <td class="info-colon">:</td>
                        <td class="info-value font-monospace">{{ $student->mobile }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Father</td>
                        <td class="info-colon">:</td>
                        <td class="info-value text-uppercase">{{ $student->father_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Mother</td>
                        <td class="info-colon">:</td>
                        <td class="info-value text-uppercase">{{ $student->mother_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Email</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $student->email ?? 'student@bharatskillnova.com' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Join</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $joinDate }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Expiry</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $expiryDate }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Signatures & Seal -->
        <div class="signature-row">
            <div class="sig-block">
                <div class="sig-script">
                    @if($student->signature_url)
                        <img src="{{ $student->signature_url }}" alt="Sign" class="sig-img">
                    @else
                        {{ ucwords(strtolower($student->full_name)) }}
                    @endif
                </div>
                <div class="sig-line"></div>
                <div class="sig-caption text-truncate">{{ ucwords(strtolower($student->full_name)) }}</div>
            </div>

            <div class="stamp-center">
                @if($hoSeal)
                    <img src="{{ $hoSeal }}" alt="Official Seal" style="width: 44px; height: 44px; object-fit: contain; mix-blend-mode: multiply;">
                @else
                    <img src="{{ asset('images/bsn-logo.png') }}" alt="Bharat SkillNova Seal" style="width: 42px; height: 42px; object-fit: contain;">
                @endif
            </div>

            <div class="sig-block">
                <div class="sig-script">
                    <img src="{{ $centreSignature }}" alt="Authorized Signatory" class="sig-img">
                </div>
                <div class="sig-line"></div>
                <div class="sig-caption">Authorized Signatory</div>
            </div>
        </div>

        <!-- Front Footer -->
        <div class="front-footer-bar">
            <span class="front-footer-text">ID Number: {{ $student->roll_no ?? $student->registration_no }}</span>
            <div class="front-footer-accent"></div>
        </div>
    </div>

    <!-- ================= BACK SIDE ================= -->
    <div class="id-card-unit">
        @include('partials.documents.watermark', ['width' => '160px', 'opacity' => '0.04'])
        @if($idLayout === 'modern_tricolour')
            <div class="id-tricolour-strip"></div>
        @endif
        <div class="slot-punch"></div>

        <div class="back-top-banner">
            <svg viewBox="0 0 340 44" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                <path d="M0,0 L340,0 L340,24 Q170,44 0,24 Z" fill="{{ $idAccent }}" />
                <path d="M0,24 Q170,44 340,24 L340,29 Q170,49 0,29 Z" fill="{{ $idPrimary }}" />
            </svg>
        </div>

        <div class="back-terms-box">
            <h3 class="back-terms-heading">TERMS AND CONDITIONS</h3>
            <p class="back-terms-text">
                1. This identity credential is non-transferable and remains the property of the issuing institute.<br>
                2. Must be presented on demand during regular classes, laboratory practicals, and examination cycles.<br>
                3. In the event of loss or damage, report immediately to the centre coordinator for official re-issuance.
            </p>
        </div>

        <div class="back-info-box">
            <table class="info-table" style="max-width: 230px;">
                <tbody>
                    <tr>
                        <td class="info-label" style="width: 60px;">Joined</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $joinDate }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Expire</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $expiryDate }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Phone</td>
                        <td class="info-colon">:</td>
                        <td class="info-value font-monospace">{{ $student->mobile }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Email</td>
                        <td class="info-colon">:</td>
                        <td class="info-value">{{ $student->email ?? 'student@bharatskillnova.com' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="back-ho-sig">
            <div class="sig-script" style="height: 26px; display: flex; align-items: center; justify-content: center;">
                <img src="{{ $hoSignature }}" alt="H.O. Signature" style="max-height: 26px; max-width: 98px; object-fit: contain; mix-blend-mode: multiply;">
            </div>
            <div class="sig-line" style="width: 96px;"></div>
            <div class="sig-caption">H.O. Signature</div>
        </div>

        <div class="back-qr-seal-row">
            <div class="qr-frame">
                @if($qrUri)
                    <img src="{{ $qrUri }}" alt="Verify QR" width="66" height="66">
                @else
                    <div class="d-flex align-items-center justify-content-center text-muted small" style="width:66px;height:66px;">QR</div>
                @endif
            </div>

            <div class="stamp-center">
                @if($hoSeal)
                    <img src="{{ $hoSeal }}" alt="Official Seal" style="width: 58px; height: 58px; object-fit: contain; mix-blend-mode: multiply;">
                @else
                    <img src="{{ asset('images/bsn-logo.png') }}" alt="Bharat SkillNova Seal" style="width: 58px; height: 58px; object-fit: contain;">
                @endif
            </div>
        </div>

        <div class="back-branding">
            <h4 class="back-franchise-name">{{ $centre?->centre_name ?? 'BHARAT SKILLNOVA ACADEMY' }}</h4>
            <div class="back-authorized-by">{{ $idHeaderLabel }}</div>
            <p class="back-address">Address: {{ $centre?->centre_address ?? (($centre?->district?->name ? $centre->district->name . ', ' : '') . ($centre?->state?->name ?? 'India')) }}</p>
        </div>

        <div class="back-bottom-accent">
            <svg viewBox="0 0 340 32" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                <path d="M0,9 Q170,-9 340,9 L340,5 Q170,-13 0,5 Z" fill="{{ $idPrimary }}" />
                <path d="M0,9 Q170,-9 340,9 L340,32 L0,32 Z" fill="{{ $idSecondary }}" />
            </svg>
        </div>
    </div>

</div>
