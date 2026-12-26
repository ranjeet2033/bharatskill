@php
    $cert = $certificate ?? ($result->certificate ?? null);
    $res = $result ?? ($cert?->result ?? ($cert?->examResult ?? null));
    $ms = $marksheet ?? ($res?->marksheet ?? ($cert?->marksheet ?? null));
    $stu = $student ?? ($cert?->student ?? ($res?->student ?? null));
    $crs = $course ?? ($cert?->course ?? ($res?->course ?? ($stu?->course ?? null)));
    $cnt = $centre ?? ($cert?->centre ?? ($res?->centre ?? ($stu?->centre ?? null)));

    $adm = $stu?->admissions?->first();
    $admDate = $adm?->admission_date
        ? $adm->admission_date->format('d-m-Y')
        : ($stu?->created_at ? $stu->created_at->format('d-m-Y') : date('d-m-Y'));

    $issueDate = $cert?->issue_date
        ? $cert->issue_date->format('d-m-Y')
        : ($ms?->issue_date ? $ms->issue_date->format('d-m-Y') : date('d-m-Y'));

    $dobFormatted = $stu?->dob ? $stu->dob->format('d-m-Y') : '18-10-2006';

    $qrUrl = $cert ? $cert->verification_url : ($ms ? $ms->verification_url : route('verify.certificate'));
    $qrSvg = \App\Services\QrCodeService::generateSvg($qrUrl, 120);

    $franchiseName = $cnt?->centre_name ?? 'BHARAT SKILLNOVA INSTITUTE';
    $franchiseAddress = $cnt?->address ?? (($cnt?->city ?? 'New Delhi') . ', ' . ($cnt?->state?->name ?? 'India'));

    // Locked Brand Identity & Dynamic Super Admin Authority Settings
    $bsnLogo = $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png');
    $masterSeal = $instituteSettings['seal_url'] ?? asset('images/bsn-logo.png');

    $staffSignature = $instituteSettings['staff_signature_url'] ?? asset('images/exam-controller-signature.png');
    $staffPosition = $instituteSettings['staff_position'] ?? 'Academic Coordinator';

    $upperAdminSignature = $instituteSettings['upper_admin_signature_url'] ?? asset('images/exam-controller-signature.png');
    $upperAdminPosition = $instituteSettings['upper_admin_position'] ?? 'Controller of Examinations';

    $headOfficeSignature = $instituteSettings['head_office_signature_url'] ?? asset('images/deepak-kumar-signature.png');
    $headOfficePosition = $instituteSettings['head_office_position'] ?? ($instituteSettings['head_office_signatory_name'] ?? 'Authorised Signatory');

    $hoStaffLogo = $instituteSettings['head_office_staff_logo_url'] ?? null;
    $hoStaffSignature = $instituteSettings['head_office_staff_signature_url'] ?? null;
    $hoStaffPosition = $instituteSettings['head_office_staff_position'] ?? 'Head Office Staff';

    $parentFoundation = 'BHARAT SKILLNOVA DEVELOPMENT MISSION';
    $cinNumber = 'U85499BR2026OPC090202';
    $regOffice = $instituteSettings['corporate_address'] ?? 'New Delhi, India';
    $helplinePhone = $instituteSettings['contact_phone'] ?? '9162384660';
    $officialEmail = $instituteSettings['official_email'] ?? 'info@bharatskillnova.com';
    $websiteUrl = $instituteSettings['website'] ?? 'www.bharatskillnova.com';
@endphp

<div class="cert-outer-sheet">
    <!-- UNIFORM BHARAT SKILLNOVA BRAND FRAME -->
    <div class="cert-brand-frame">
        <div class="cert-inner-frame">

            <!-- BRAND CORNER ORNAMENTS -->
            <div class="cert-corner corner-tl"></div>
            <div class="cert-corner corner-tr"></div>
            <div class="cert-corner corner-bl"></div>
            <div class="cert-corner corner-br"></div>

            <!-- FAINT BRAND WATERMARK LOGO -->
            <div class="cert-watermark-bg">
                <img src="{{ $bsnLogo }}" alt="Bharat SkillNova Watermark" class="cert-watermark-img">
            </div>

            <div class="cert-main-content">

                <!-- 1. HEADER SECTION -->
                <div class="cert-header-grid">
                    <!-- Left: Official Bharat SkillNova Logo -->
                    <div class="cert-logo-box">
                        <img src="{{ $bsnLogo }}"
                             alt="Bharat SkillNova"
                             class="cert-bsn-logo"
                             onerror="this.onerror=null;this.src='{{ asset('images/bsn-logo.png') }}';">
                    </div>

                    <!-- Center: Bharat SkillNova Brand Identity -->
                    <div class="cert-brand-box">
                        <div class="cert-brand-title-row">
                            <h1 class="cert-title-brand">
                                <span class="bsn-navy">BHARAT</span>
                                <span class="bsn-orange">SKILL</span><span class="bsn-green">NOVA</span>
                            </h1>
                        </div>
                        <div class="cert-brand-sub-tagline">Learn &bull; Skill &bull; Grow &bull; Excel</div>

                        <div class="cert-legal-text">
                            <div class="fw-bold">{{ $parentFoundation }}</div>
                            <div class="cert-cin-line">
                                <strong>CIN :- {{ $cinNumber }}</strong> &nbsp;&bull;&nbsp;
                                <span>Empowering India Through Skill Education</span>
                            </div>
                        </div>

                        <div class="cert-auth-badge">
                            AUTHORIZED COURSE COMPLETION CERTIFICATE
                        </div>
                    </div>

                    <!-- Right: Student Passport Photograph (+ optional H.O. Staff Logo badge) -->
                    <div class="cert-photo-box">
                        <div class="cert-student-photo-frame">
                            @if(!empty($stu?->photo_url))
                                <img src="{{ $stu->photo_url }}" alt="{{ $stu->full_name }}" class="cert-student-photo-img" onerror="this.onerror=null;this.src='https://placehold.co/110x140?text=Photo';">
                            @elseif(!empty($stu?->photo_path) && file_exists(public_path('uploads/' . $stu->photo_path)))
                                <img src="{{ asset('uploads/' . $stu->photo_path) }}" alt="{{ $stu->full_name }}" class="cert-student-photo-img">
                            @else
                                <div class="cert-photo-placeholder">
                                    <i class="fa-solid fa-user-graduate"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. SERIALS & TITLE ROW -->
                <div class="cert-meta-bar">
                    <div class="cert-serial-col">
                        <div class="cert-meta-item">
                            <span class="cert-meta-lbl">Certificate No.</span>
                            <span class="cert-meta-sep">:</span>
                            <strong class="cert-meta-val bsn-navy">{{ $cert->certificate_no ?? '2608248430002' }}</strong>
                        </div>
                        <div class="cert-meta-item">
                            <span class="cert-meta-lbl">Regd. No.</span>
                            <span class="cert-meta-sep">:</span>
                            <strong class="cert-meta-val">{{ $stu->registration_no ?? 'BSN/26/0001' }}</strong>
                        </div>
                        <div class="cert-meta-item">
                            <span class="cert-meta-lbl">Sl. No.</span>
                            <span class="cert-meta-sep">:</span>
                            <strong class="cert-meta-val">{{ $cert->serial_no ?? '25081345' }}</strong>
                        </div>
                        <div class="cert-meta-item">
                            <span class="cert-meta-lbl">Roll No.</span>
                            <span class="cert-meta-sep">:</span>
                            <strong class="cert-meta-val">{{ $stu->roll_no ?? '0800002' }}</strong>
                        </div>
                    </div>

                    <div class="cert-ribbon-col">
                        <div class="cert-ribbon-eyebrow">
                            <span class="cert-eyebrow-line"></span>
                            <span>OF COURSE COMPLETION</span>
                            <span class="cert-eyebrow-line"></span>
                        </div>
                        <div class="cert-badge-ribbon">
                            <i class="fa-solid fa-award cert-ribbon-icon"></i>
                            <span>CERTIFICATE</span>
                            <i class="fa-solid fa-award cert-ribbon-icon"></i>
                        </div>
                    </div>

                    <div class="cert-serial-spacer">
                        @if(!empty($hoStaffLogo))
                            <img src="{{ $hoStaffLogo }}" alt="Head Office Staff Logo" class="cert-ho-staff-logo">
                        @endif
                    </div>
                </div>

                <!-- 3. MAIN STATEMENT OF HONOUR -->
                <div class="cert-body-statement">
                    <div class="cert-statement-row">
                        <span class="cert-statement-lead">This is to certify that Mr./Ms./Mrs. :</span>
                        <span class="cert-fill-student">{{ strtoupper($stu->full_name ?? 'CANDIDATE NAME') }}</span>
                    </div>

                    <div class="cert-statement-row">
                        <span class="cert-statement-lead">Son/Daughter/Wife of Mr. :</span>
                        <span class="cert-fill-father">{{ strtoupper($stu->father_name ?? 'GUARDIAN NAME') }}</span>
                    </div>

                    <div class="cert-statement-row">
                        <span class="cert-statement-lead">Has successfully completed the course of :</span>
                        <span class="cert-fill-course">{{ strtoupper($crs->course_name ?? 'ADVANCE DIPLOMA IN COMPUTER APPLICATION') }}</span>
                    </div>

                    <div class="cert-grid-row">
                        <div class="cert-grid-item">
                            <span class="cert-grid-lbl">Course Duration :</span>
                            <strong class="cert-grid-val">{{ $crs->duration ?? '12 Months' }}</strong>
                        </div>
                        <div class="cert-grid-item text-center">
                            <span class="cert-grid-lbl">Grade Awarded :</span>
                            <strong class="cert-grid-val bsn-green">{{ $res->grade ?? 'A' }}</strong>
                        </div>
                        <div class="cert-grid-item text-end">
                            <span class="cert-grid-lbl">D.O.B. :</span>
                            <strong class="cert-grid-val">{{ $dobFormatted }}</strong>
                        </div>
                    </div>

                    <div class="cert-center-row">
                        <span class="cert-center-lbl">Authorized Study Centre :</span>
                        <span class="cert-center-val">{{ strtoupper($franchiseName) }}, {{ strtoupper($franchiseAddress) }}</span>
                    </div>

                    <div class="cert-dates-row">
                        <div>
                            <span class="cert-date-lbl">Date of Admission :</span>
                            <strong class="cert-date-val">{{ $admDate }}</strong>
                        </div>
                        <div>
                            <span class="cert-date-lbl">Date of Issue :</span>
                            <strong class="cert-date-val">{{ $issueDate }}</strong>
                        </div>
                    </div>
                </div>

                <!-- 4. SECURITY, SIGNATURES & ACCREDITATION FOOTER -->
                <div class="cert-footer-section">
                    <div class="cert-grading-strip">
                        Assessment Grading : A - Excellent (75% &amp; Above) &bull; B - Good (50% to 74%) &bull; C - Satisfactory (30% to 49%) &bull; D - Below 30%
                    </div>

                    <div class="cert-bottom-action-grid">
                        <!-- QR Code -->
                        <div class="cert-qr-cell">
                            <div class="cert-qr-box">{!! $qrSvg !!}</div>
                            <div class="cert-qr-caption">Scan to Verify</div>
                        </div>

                        <!-- Official Seal / Mohar -->
                        <div class="cert-verified-cell">
                            <div class="cert-seal-wrap">
                                <img src="{{ $masterSeal }}" alt="Bharat SkillNova Official Seal" class="cert-verified-seal-img">
                            </div>
                            <div class="cert-sign-label">Verified Seal</div>
                        </div>

                        <!-- Center: Accreditation Badges & Corporate Contact -->
                        <div class="cert-accreditation-cell">
                            @include('partials.documents.accreditation_badges', [
                                'height' => '26px',
                                'gap' => '8px',
                                'class' => 'mb-1',
                            ])
                            <div class="cert-corporate-address">
                                Head Office : {{ $regOffice }}
                            </div>
                            <div class="cert-contact-strip">
                                <span><i class="fa-solid fa-globe me-1"></i> {{ $websiteUrl }}</span>
                                <span><i class="fa-solid fa-envelope me-1"></i> {{ $officialEmail }}</span>
                                <span><i class="fa-solid fa-phone me-1"></i> {{ $helplinePhone }}</span>
                            </div>
                        </div>

                        <!-- Staff / Upper Admin Signature -->
                        <div class="cert-signature-cell">
                            <div class="cert-sig-box">
                                <img src="{{ $hoStaffSignature ?: $staffSignature }}" alt="Staff Signature" class="cert-sig-img">
                            </div>
                            <div class="cert-sign-rule"></div>
                            <div class="cert-sign-label">{{ $hoStaffSignature ? $hoStaffPosition : $staffPosition }}</div>
                            <div class="cert-sign-org">{{ $upperAdminPosition }}</div>
                        </div>

                        <!-- Head Office Authorised Signature -->
                        <div class="cert-signature-cell">
                            <div class="cert-sig-box">
                                <img src="{{ $headOfficeSignature }}" alt="Head Office Signature" class="cert-sig-img">
                            </div>
                            <div class="cert-sign-rule"></div>
                            <div class="cert-sign-label">{{ $headOfficePosition }}</div>
                            <div class="cert-sign-org">BHARAT SKILLNOVA</div>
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

/* UNIFORM BHARAT SKILLNOVA CERTIFICATE FRAME (A4 LANDSCAPE) */
.cert-outer-sheet {
    width: 297mm;
    min-height: 204mm;
    margin: 0 auto;
    padding: 4mm;
    background: #ffffff;
    box-shadow: 0 12px 36px rgba(11, 61, 145, 0.14);
    box-sizing: border-box;
    position: relative;
    display: flex;
    flex-direction: column;
    font-family: 'Inter', sans-serif;
    color: #0f172a;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

.cert-brand-frame {
    width: 100%;
    flex: 1;
    border: 4px solid #0B3D91;
    padding: 3px;
    box-sizing: border-box;
    position: relative;
    background: #ffffff;
    display: flex;
    flex-direction: column;
}

.cert-inner-frame {
    width: 100%;
    flex: 1;
    border: 2px solid #FF8A00;
    padding: 18px 28px 14px 28px;
    box-sizing: border-box;
    position: relative;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 8px;
}

/* BRAND CORNER ORNAMENTS (#0B3D91 + #0F9D58) */
.cert-corner {
    position: absolute;
    width: 24px;
    height: 24px;
    border: 3.5px solid #0B3D91;
    z-index: 3;
    pointer-events: none;
}
.cert-corner::after {
    content: '';
    position: absolute;
    width: 12px;
    height: 12px;
    border: 2px solid #0F9D58;
}
.corner-tl { top: 6px; left: 6px; border-right: none; border-bottom: none; }
.corner-tl::after { top: 3px; left: 3px; border-right: none; border-bottom: none; }
.corner-tr { top: 6px; right: 6px; border-left: none; border-bottom: none; }
.corner-tr::after { top: 3px; right: 3px; border-left: none; border-bottom: none; }
.corner-bl { bottom: 6px; left: 6px; border-right: none; border-top: none; }
.corner-bl::after { bottom: 3px; left: 3px; border-right: none; border-top: none; }
.corner-br { bottom: 6px; right: 6px; border-left: none; border-top: none; }
.corner-br::after { bottom: 3px; right: 3px; border-left: none; border-top: none; }

.cert-watermark-bg {
    position: absolute;
    top: 52%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 340px;
    opacity: 0.045;
    pointer-events: none;
    z-index: 0;
}
.cert-watermark-img {
    width: 100%;
    height: auto;
}

.cert-main-content {
    position: relative;
    z-index: 1;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 8px;
}

/* 1. HEADER */
.cert-header-grid {
    display: grid;
    grid-template-columns: 155px 1fr 155px;
    align-items: center;
    gap: 12px;
    padding-bottom: 6px;
    border-bottom: 1.5px solid #e2e8f0;
}
.cert-logo-box { text-align: left; }
.cert-bsn-logo {
    max-height: 92px;
    max-width: 150px;
    object-fit: contain;
}
.cert-brand-box {
    text-align: center;
    min-width: 0;
}
.cert-title-brand {
    font-family: 'Poppins', sans-serif;
    font-size: 1.9rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    margin: 0;
    line-height: 1.05;
}
.cert-brand-sub-tagline {
    font-family: 'Poppins', sans-serif;
    font-size: 0.78rem;
    font-weight: 600;
    color: #0B3D91;
    letter-spacing: 1px;
    margin-top: 2px;
}
.cert-legal-text {
    font-size: 0.72rem;
    color: #334155;
    line-height: 1.3;
    margin-top: 2px;
}
.cert-cin-line {
    font-size: 0.72rem;
    color: #0f172a;
}
.cert-auth-badge {
    display: inline-flex;
    align-items: center;
    background: #0B3D91;
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 0.70rem;
    letter-spacing: 1.1px;
    padding: 4px 18px;
    border-radius: 4px;
    border-bottom: 2px solid #FF8A00;
    margin-top: 4px;
    text-transform: uppercase;
}

.cert-photo-box { text-align: right; padding-right: 6px; }
.cert-student-photo-frame {
    display: inline-block;
    width: 96px;
    height: 118px;
    border: 2.5px solid #0B3D91;
    border-radius: 4px;
    padding: 2px;
    background: #ffffff;
    box-shadow: 0 3px 10px rgba(11, 61, 145, 0.12);
}
.cert-student-photo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.cert-photo-placeholder {
    width: 100%;
    height: 100%;
    background: #f8fafc;
    color: #0B3D91;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

/* 2. META & TITLE */
.cert-meta-bar {
    display: grid;
    grid-template-columns: 260px 1fr 220px;
    align-items: center;
}
.cert-serial-col {
    font-size: 0.78rem;
    line-height: 1.45;
}
.cert-meta-item { display: flex; align-items: center; }
.cert-meta-lbl { width: 105px; font-weight: 600; color: #334155; }
.cert-meta-sep { width: 10px; font-weight: 700; color: #0B3D91; }
.cert-meta-val { font-family: 'Poppins', sans-serif; font-weight: 700; color: #0f172a; }

.cert-ribbon-col {
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.cert-ribbon-eyebrow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.64rem;
    font-weight: 700;
    letter-spacing: 2.5px;
    color: #0F9D58;
    text-transform: uppercase;
}
.cert-eyebrow-line {
    display: inline-block;
    width: 28px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #FF8A00);
}
.cert-eyebrow-line:last-child {
    background: linear-gradient(90deg, #FF8A00, transparent);
}
.cert-badge-ribbon {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    background: linear-gradient(135deg, #082a63 0%, #0B3D91 50%, #082a63 100%);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 1.48rem;
    font-weight: 800;
    letter-spacing: 6px;
    padding: 7px 34px;
    border-radius: 50px;
    border: 2px solid #FF8A00;
    outline: 2px solid #0B3D91;
    outline-offset: 2px;
    box-shadow: 0 5px 14px rgba(11, 61, 145, 0.22);
    text-transform: uppercase;
}
.cert-ribbon-icon {
    color: #FF8A00;
    font-size: 1.15rem;
    letter-spacing: 0;
}
.cert-serial-spacer { text-align: right; }
.cert-ho-staff-logo {
    max-height: 54px;
    max-width: 120px;
    object-fit: contain;
}

/* 3. MAIN STATEMENT */
.cert-body-statement {
    padding: 6px 10px;
    text-align: left;
}
.cert-statement-row {
    font-size: 1rem;
    margin-bottom: 10px;
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 8px;
}
.cert-statement-lead {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    color: #334155;
    font-size: 0.98rem;
}
.cert-fill-student, .cert-fill-father, .cert-fill-course {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    color: #0B3D91;
    letter-spacing: 0.4px;
    border-bottom: 2px solid #0F9D58;
    padding: 0 6px 1px 4px;
}
.cert-fill-student {
    font-size: 1.3rem;
    font-weight: 800;
}
.cert-fill-course {
    color: #0B3D91;
}

.cert-grid-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    font-size: 0.92rem;
    margin-top: 8px;
    margin-bottom: 8px;
    padding: 8px 14px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-left: 4px solid #0B3D91;
    border-right: 4px solid #0F9D58;
    border-radius: 6px;
}
.cert-grid-lbl {
    font-weight: 600;
    color: #334155;
    margin-right: 4px;
}
.cert-grid-val {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #0f172a;
}

.cert-center-row {
    font-size: 0.94rem;
    margin: 5px 0;
}
.cert-center-lbl {
    font-weight: 600;
    color: #334155;
    margin-right: 4px;
}
.cert-center-val {
    font-family: 'Poppins', sans-serif;
    color: #0B3D91;
    font-weight: 700;
}

.cert-dates-row {
    display: flex;
    justify-content: space-between;
    font-size: 0.90rem;
    margin-top: 5px;
}
.cert-date-lbl {
    font-weight: 600;
    color: #334155;
    margin-right: 4px;
}
.cert-date-val {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #0f172a;
}

/* 4. FOOTER & SECURITY */
.cert-grading-strip {
    background: #0B3D91;
    color: #ffffff;
    border-top: 2px solid #FF8A00;
    border-bottom: 2px solid #0F9D58;
    font-family: 'Inter', sans-serif;
    font-size: 0.72rem;
    font-weight: 600;
    text-align: center;
    padding: 4px 10px;
    border-radius: 3px;
    margin-bottom: 6px;
}

.cert-bottom-action-grid {
    display: grid;
    grid-template-columns: 88px 92px 1fr 136px 136px;
    align-items: end;
    gap: 10px;
}

.cert-qr-cell { text-align: center; }
.cert-qr-box {
    display: inline-block;
    padding: 3px;
    background: #ffffff;
    border: 1.5px solid #0B3D91;
    border-radius: 4px;
    line-height: 0;
}
.cert-qr-box svg { width: 74px; height: 74px; }
.cert-qr-caption {
    font-size: 0.64rem;
    font-weight: 700;
    color: #0B3D91;
    margin-top: 2px;
}

.cert-verified-cell { text-align: center; }
.cert-seal-wrap {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
}
.cert-verified-seal-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    mix-blend-mode: multiply;
}
.cert-sign-label {
    font-family: 'Poppins', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    color: #0B3D91;
    margin-top: 2px;
}
.cert-sign-org {
    font-size: 0.60rem;
    font-weight: 600;
    color: #475569;
}

.cert-accreditation-cell { text-align: center; }
.cert-corporate-address {
    font-size: 0.66rem;
    color: #334155;
    margin-top: 3px;
    font-weight: 600;
}
.cert-contact-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-size: 0.62rem;
    color: #0B3D91;
    font-weight: 600;
}

.cert-signature-cell { text-align: center; }
.cert-sig-box {
    height: 48px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}
.cert-sig-img {
    max-height: 46px;
    max-width: 132px;
    object-fit: contain;
    mix-blend-mode: multiply;
}
.cert-sign-rule {
    border-top: 1.5px solid #0B3D91;
    width: 100%;
    margin-top: 2px;
    margin-bottom: 2px;
}

@media screen and (max-width: 991px) {
    .cert-outer-sheet {
        width: 100% !important;
        max-width: 100% !important;
        min-height: auto !important;
        padding: 3px !important;
    }
    .cert-inner-frame { padding: 10px 8px !important; }
    .cert-header-grid { grid-template-columns: 1fr !important; text-align: center !important; }
    .cert-meta-bar { grid-template-columns: 1fr !important; gap: 8px !important; text-align: center !important; }
    .cert-bottom-action-grid { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
    .cert-accreditation-cell { grid-column: 1 / -1 !important; }
}

@media print {
    @page { size: A4 landscape; margin: 0; }
    *, *::before, *::after {
        box-sizing: border-box !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    html, body, .student-main-content, .container-fluid, .overflow-x-auto {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: #ffffff !important;
        overflow: visible !important;
    }
    .cert-outer-sheet {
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
    .cert-brand-frame, .cert-inner-frame {
        height: 100% !important;
        min-height: 100% !important;
    }
}
</style>
