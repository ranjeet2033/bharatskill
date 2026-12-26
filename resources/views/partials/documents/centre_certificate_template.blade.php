{{-- SHARED MASTER AUTHORIZED STUDY CENTRE AFFILIATION CERTIFICATE (A4 LANDSCAPE) --}}
@php
    $instName = strtoupper($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA');
    $parentFoundation = 'BHARAT SKILLNOVA DEVELOPMENT MISSION';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'New Delhi, India';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@bharatskillnova.com';
    $websiteUrl = $instituteSettings['website'] ?? 'www.bharatskillnova.com';

    $bsnLogo = $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png');
    $centreLogo = $centre->centre_logo_url ?? null;
    $masterSeal = $instituteSettings['seal_url'] ?? asset('images/bsn-logo.png');

    $upperAdminSignature = $instituteSettings['upper_admin_signature_url'] ?? asset('images/exam-controller-signature.png');
    $upperAdminPosition = $instituteSettings['upper_admin_position'] ?? 'Controller of Examinations';

    $headOfficeSignature = $instituteSettings['head_office_signature_url'] ?? asset('images/deepak-kumar-signature.png');
    $headOfficePosition = $instituteSettings['head_office_position'] ?? ($instituteSettings['head_office_signatory_name'] ?? 'Authorised Signatory');

    $hoStaffLogo = $instituteSettings['head_office_staff_logo_url'] ?? null;

    $verifyUrl = route('franchise.search', ['centre_code' => $centre->centre_code]);
    $qrSvg = \App\Services\QrCodeService::generateSvg($verifyUrl, 120);

    $fullLocation = collect([
        $centre->address ?? null,
        $centre->city ?? null,
        $centre->district?->name ?? null,
        $centre->state?->name ?? null,
    ])->filter()->implode(', ');
    if (!empty($centre->pincode)) {
        $fullLocation .= ($fullLocation ? ' - ' : '') . $centre->pincode;
    }
@endphp

<div class="ccert-outer-sheet">
    <div class="ccert-brand-frame">
        <div class="ccert-inner-frame">
            <!-- BRAND CORNER ORNAMENTS -->
            <div class="ccert-corner ccert-corner-tl"></div>
            <div class="ccert-corner ccert-corner-tr"></div>
            <div class="ccert-corner ccert-corner-bl"></div>
            <div class="ccert-corner ccert-corner-br"></div>

            <!-- SUBTLE WATERMARK -->
            @include('partials.documents.watermark', ['width' => '290px', 'opacity' => '0.045'])

            <div class="ccert-content">
                <!-- 1. HEADER SECTION -->
                <div class="ccert-header-layout">
                    <!-- Left: Official Bharat SkillNova Logo -->
                    <div class="ccert-logo-box">
                        <img src="{{ $bsnLogo }}"
                             alt="{{ $instName }}"
                             class="ccert-main-logo"
                             onerror="this.onerror=null;this.src='{{ asset('images/bsn-logo.png') }}';">
                    </div>

                    <!-- Center: Bharat SkillNova Brand Identity -->
                    <div class="ccert-brand-box">
                        <div class="ccert-brand-title-row">
                            <h1 class="ccert-title-inst">
                                <span class="bsn-navy">BHARAT</span>
                                <span class="bsn-orange">SKILL</span><span class="bsn-green">NOVA</span>
                            </h1>
                        </div>
                        <div class="ccert-brand-sub-tagline">Learn &bull; Skill &bull; Grow &bull; Excel</div>

                        <div class="ccert-legal-text">
                            <div class="fw-bold">{{ $parentFoundation }}</div>
                            <div class="ccert-cin-line">
                                <strong>CIN :- {{ $cinNumber }}</strong> &nbsp;&bull;&nbsp;
                                <span>Empowering India Through Skill Education</span>
                            </div>
                        </div>

                        <div class="ccert-auth-badge">
                            NATIONAL FRANCHISE ACCREDITATION BOARD
                        </div>
                    </div>

                    <!-- Right: Centre Logo / H.O. Staff Logo / Centre Code -->
                    <div class="ccert-right-box">
                        @if(!empty($hoStaffLogo))
                            <img src="{{ $hoStaffLogo }}" alt="Head Office Staff Logo" class="ccert-centre-logo me-1">
                        @elseif(!empty($centreLogo))
                            <img src="{{ $centreLogo }}" alt="{{ $centre->centre_name }}" class="ccert-centre-logo">
                        @else
                            <div class="ccert-code-badge">
                                <span class="ccert-code-lbl">CENTRE CODE</span>
                                <span class="ccert-code-val">{{ $centre->centre_code }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. TITLE BANNER -->
                <div class="ccert-title-wrap">
                    <div class="ccert-title-divider"></div>
                    <h2 class="ccert-award-title">CERTIFICATE OF AUTHORIZED STUDY CENTRE</h2>
                    <div class="ccert-title-divider"></div>
                </div>

                <!-- 3. PROSE BODY -->
                <div class="ccert-body">
                    <div class="ccert-lead">This is to officially certify that Central Directorate of Examinations &amp; Academic Accreditation has approved the affiliation of</div>

                    <div class="ccert-centre-name">{{ strtoupper($centre->centre_name) }}</div>

                    <p class="ccert-prose">
                        Under the Directorship of <strong class="bsn-navy">{{ strtoupper($centre->director_name) }}</strong>, located at <strong>{{ $fullLocation ?: 'Authorized Campus' }}</strong>, having fulfilled the prescribed standards of computer laboratory infrastructure, qualified faculty, and institutional ethics, is hereby formally accredited and recognized as an <strong class="bsn-green">Authorized Study Centre (ASC)</strong> to conduct approved Computer Software, Hardware, Accounting &amp; Vocational Courses.
                    </p>

                    <!-- 4. META GRID -->
                    <div class="ccert-meta-grid">
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Affiliation Code</span>
                            <span class="ccert-meta-val bsn-navy">{{ $centre->centre_code }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Grant Date</span>
                            <span class="ccert-meta-val">{{ $centre->affiliation_date?->format('d M, Y') ?? now()->format('d M, Y') }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Valid Upto</span>
                            <span class="ccert-meta-val">{{ $centre->valid_upto?->format('d M, Y') ?? 'Permanent / Active' }}</span>
                        </div>
                        <div class="ccert-meta-card">
                            <span class="ccert-meta-lbl">Lab Workstations</span>
                            <span class="ccert-meta-val">{{ $centre->lab_capacity ?? 15 }} Terminals (Active)</span>
                        </div>
                    </div>
                </div>

                <!-- 5. FOOTER: QR, MOHAR, BADGES & SIGNATURES -->
                <div class="ccert-footer-wrap">
                    <div class="ccert-bottom-action-grid">
                        <!-- QR Verification -->
                        <div class="ccert-qr-cell">
                            <div class="ccert-qr-box">{!! $qrSvg !!}</div>
                            <div class="ccert-qr-caption">Scan to Verify</div>
                        </div>

                        <!-- Official Seal / Mohar -->
                        <div class="ccert-verified-cell">
                            <div class="ccert-seal-wrap">
                                <img src="{{ $masterSeal }}" alt="Bharat SkillNova Official Mohar" class="ccert-verified-seal-img">
                            </div>
                            <div class="ccert-sign-label">Official Mohar</div>
                            <div class="ccert-sign-org">H.O. SEAL</div>
                        </div>

                        <!-- Center: Accreditation Badges & Corporate Contact -->
                        <div class="ccert-accreditation-cell">
                            @include('partials.documents.accreditation_badges', [
                                'height' => '26px',
                                'gap' => '8px',
                                'class' => 'mb-1',
                            ])
                            <div class="ccert-corporate-address">
                                Head Office : {{ $regOffice }}
                            </div>
                            <div class="ccert-contact-strip">
                                <span><i class="fa-solid fa-globe me-1"></i> {{ $websiteUrl }}</span>
                                <span><i class="fa-solid fa-envelope me-1"></i> {{ $officialEmail }}</span>
                                <span><i class="fa-solid fa-phone me-1"></i> {{ $helplinePhone }}</span>
                            </div>
                        </div>

                        <!-- Upper Admin Signature -->
                        <div class="ccert-signature-cell">
                            <div class="ccert-sig-box">
                                <img src="{{ $upperAdminSignature }}" alt="{{ $upperAdminPosition }}" class="ccert-sig-img">
                            </div>
                            <div class="ccert-sign-rule"></div>
                            <div class="ccert-sign-label">{{ $upperAdminPosition }}</div>
                            <div class="ccert-sign-org">CENTRAL BOARD</div>
                        </div>

                        <!-- Head Office Signature -->
                        <div class="ccert-signature-cell">
                            <div class="ccert-sig-box">
                                <img src="{{ $headOfficeSignature }}" alt="{{ $headOfficePosition }}" class="ccert-sig-img">
                            </div>
                            <div class="ccert-sign-rule"></div>
                            <div class="ccert-sign-label">{{ $headOfficePosition }}</div>
                            <div class="ccert-sign-org">{{ $instName }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap');

.bsn-navy { color: #0B3D91 !important; }
.bsn-orange { color: #FF8A00 !important; }
.bsn-green { color: #0F9D58 !important; }

.ccert-outer-sheet {
    width: 297mm;
    max-width: 100%;
    min-height: 204mm;
    margin: 0 auto;
    background: #ffffff;
    padding: 4mm;
    box-shadow: 0 12px 36px rgba(11, 61, 145, 0.14);
    font-family: 'Inter', sans-serif;
    color: #0f172a;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.ccert-brand-frame {
    border: 4px solid #0B3D91;
    padding: 3px;
    background: #ffffff;
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.ccert-inner-frame {
    border: 2px solid #FF8A00;
    padding: 16px 24px 14px 24px;
    position: relative;
    overflow: hidden;
    flex: 1;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    background: #ffffff;
}

.ccert-corner {
    position: absolute;
    width: 28px;
    height: 28px;
    border: 4px solid #0B3D91;
    z-index: 3;
    pointer-events: none;
}
.ccert-corner::after {
    content: '';
    position: absolute;
    width: 14px;
    height: 14px;
    border: 2px solid #0F9D58;
}
.ccert-corner-tl { top: 4px; left: 4px; border-right: none; border-bottom: none; }
.ccert-corner-tl::after { top: 3px; left: 3px; border-right: none; border-bottom: none; }
.ccert-corner-tr { top: 4px; right: 4px; border-left: none; border-bottom: none; }
.ccert-corner-tr::after { top: 3px; right: 3px; border-left: none; border-bottom: none; }
.ccert-corner-bl { bottom: 4px; left: 4px; border-right: none; border-top: none; }
.ccert-corner-bl::after { bottom: 3px; left: 3px; border-right: none; border-top: none; }
.ccert-corner-br { bottom: 4px; right: 4px; border-left: none; border-top: none; }
.ccert-corner-br::after { bottom: 3px; right: 3px; border-left: none; border-top: none; }

.ccert-content {
    position: relative;
    z-index: 2;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.ccert-header-layout {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 6px;
}

.ccert-logo-box {
    width: 120px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ccert-main-logo {
    max-width: 118px;
    max-height: 86px;
    object-fit: contain;
}

.ccert-brand-box {
    flex-grow: 1;
    text-align: center;
}
.ccert-title-inst {
    font-family: 'Poppins', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    margin: 0;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    line-height: 1.05;
}
.ccert-brand-sub-tagline {
    font-family: 'Poppins', sans-serif;
    font-size: 0.78rem;
    font-weight: 600;
    color: #0B3D91;
    letter-spacing: 1px;
    margin-top: 2px;
}
.ccert-legal-text {
    font-size: 0.74rem;
    color: #334155;
    margin-top: 2px;
    line-height: 1.3;
}
.ccert-cin-line { font-size: 0.74rem; color: #0f172a; }

.ccert-auth-badge {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 18px;
    background: #0B3D91;
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.1px;
    border-radius: 4px;
    border-bottom: 2px solid #FF8A00;
    text-transform: uppercase;
}

.ccert-right-box {
    width: 120px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ccert-centre-logo {
    max-width: 108px;
    max-height: 82px;
    object-fit: contain;
}
.ccert-code-badge {
    border: 1.5px solid #0B3D91;
    border-top: 3px solid #FF8A00;
    background: #f8fafc;
    border-radius: 6px;
    padding: 6px 10px;
    text-align: center;
}
.ccert-code-lbl {
    display: block;
    font-size: 0.56rem;
    font-weight: 700;
    color: #0B3D91;
    letter-spacing: 0.6px;
}
.ccert-code-val {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 0.85rem;
    font-weight: 800;
    color: #0f172a;
}

.ccert-title-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 4px 0 8px 0;
}
.ccert-title-divider {
    flex-grow: 1;
    height: 2px;
    background: linear-gradient(90deg, transparent, #FF8A00, #0F9D58, transparent);
}
.ccert-award-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1.38rem;
    font-weight: 800;
    color: #0B3D91;
    letter-spacing: 1.4px;
    margin: 0;
    text-transform: uppercase;
    white-space: nowrap;
}

.ccert-body {
    text-align: center;
    padding: 0 22px;
}
.ccert-lead {
    font-size: 0.96rem;
    color: #334155;
    font-weight: 500;
    margin-bottom: 6px;
}
.ccert-centre-name {
    font-family: 'Poppins', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    color: #0B3D91;
    border-bottom: 2.5px solid #FF8A00;
    display: inline-block;
    padding: 0 22px 4px 22px;
    margin-bottom: 10px;
    letter-spacing: 0.5px;
}
.ccert-prose {
    font-size: 0.94rem;
    line-height: 1.62;
    color: #1e293b;
    max-width: 920px;
    margin: 0 auto 14px auto;
}

.ccert-meta-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    max-width: 920px;
    margin: 0 auto 10px auto;
}
.ccert-meta-card {
    background: #f8fafc;
    border: 1.5px solid #0B3D91;
    border-top: 3px solid #0F9D58;
    border-radius: 6px;
    padding: 7px 10px;
    text-align: center;
}
.ccert-meta-lbl {
    display: block;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #0B3D91;
    letter-spacing: 0.5px;
}
.ccert-meta-val {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 0.90rem;
    font-weight: 700;
    color: #0f172a;
}

.ccert-footer-wrap {
    margin-top: 8px;
    border-top: 1.5px solid #FF8A00;
    padding-top: 8px;
}
.ccert-bottom-action-grid {
    display: grid;
    grid-template-columns: 88px 94px 1fr 136px 136px;
    align-items: end;
    gap: 10px;
}

.ccert-qr-cell { text-align: center; }
.ccert-qr-box {
    display: inline-block;
    padding: 3px;
    background: #ffffff;
    border: 1.5px solid #0B3D91;
    border-radius: 4px;
    line-height: 0;
}
.ccert-qr-box svg { width: 74px; height: 74px; }
.ccert-qr-caption {
    font-size: 0.62rem;
    font-weight: 700;
    color: #0B3D91;
    margin-top: 2px;
    text-transform: uppercase;
}

.ccert-verified-cell { text-align: center; }
.ccert-seal-wrap {
    width: 74px;
    height: 74px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ccert-verified-seal-img {
    width: 72px;
    height: 72px;
    object-fit: contain;
    mix-blend-mode: multiply;
}

.ccert-accreditation-cell {
    text-align: center;
    align-self: center;
}
.ccert-corporate-address {
    font-size: 0.68rem;
    font-weight: 600;
    color: #334155;
    margin-top: 3px;
}
.ccert-contact-strip {
    display: flex;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
    font-size: 0.64rem;
    font-weight: 600;
    color: #0B3D91;
}

.ccert-signature-cell { text-align: center; }
.ccert-sig-box {
    height: 50px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    margin-bottom: 2px;
}
.ccert-sig-img {
    max-height: 46px;
    max-width: 128px;
    object-fit: contain;
    mix-blend-mode: multiply;
}
.ccert-sign-rule {
    border-top: 1.5px solid #0B3D91;
    margin: 0 6px;
}
.ccert-sign-label {
    font-family: 'Poppins', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    color: #0B3D91;
    margin-top: 2px;
}
.ccert-sign-org {
    font-size: 0.60rem;
    font-weight: 600;
    color: #475569;
}

@media screen and (max-width: 991px) {
    .ccert-outer-sheet {
        width: 100% !important;
        min-height: auto !important;
        padding: 3px !important;
    }
    .ccert-inner-frame { padding: 12px 10px !important; }
    .ccert-header-layout { flex-direction: column !important; gap: 6px !important; }
    .ccert-title-inst { font-size: 1.15rem !important; }
    .ccert-award-title { font-size: 0.9rem !important; white-space: normal !important; text-align: center !important; }
    .ccert-centre-name { font-size: 1.1rem !important; }
    .ccert-meta-grid { grid-template-columns: 1fr 1fr !important; }
    .ccert-bottom-action-grid { grid-template-columns: 1fr 1fr !important; gap: 10px !important; }
    .ccert-accreditation-cell { grid-column: 1 / -1 !important; }
}

@media print {
    @page { size: A4 landscape; margin: 0; }
    *, *::before, *::after {
        box-sizing: border-box !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    html, body, .container-fluid {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: #ffffff !important;
        overflow: visible !important;
    }
    .no-print, .no-print-bar { display: none !important; }
    .ccert-outer-sheet {
        box-shadow: none !important;
        margin: 0 auto !important;
        padding: 5mm !important;
        width: 297mm !important;
        max-width: 297mm !important;
        height: 209mm !important;
        min-height: 209mm !important;
        max-height: 209mm !important;
        overflow: hidden !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
        break-inside: avoid !important;
        break-after: avoid !important;
    }
    .ccert-brand-frame, .ccert-inner-frame {
        height: 100% !important;
        min-height: 100% !important;
    }
}
</style>
