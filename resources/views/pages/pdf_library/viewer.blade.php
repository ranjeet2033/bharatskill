<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>{{ $pdf->title }} - Secure PDF Viewer | Bharat SkillNova</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            background: #0b1329;
            font-family: 'Inter', sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }
        .viewer-topbar {
            height: 58px;
            background: #0B3D91;
            border-bottom: 3px solid #FF8A00;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            gap: 12px;
        }
        .viewer-stage {
            position: relative;
            width: 100%;
            height: calc(100vh - 58px);
            background: #f8fafc;
            overflow: hidden;
        }
        .viewer-iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }
        /* Blocks Google Drive top-right pop-out / open-in-new-tab button */
        .drive-popout-shield {
            position: absolute;
            top: 0;
            right: 0;
            width: 72px;
            height: 60px;
            z-index: 20;
            background: transparent;
            cursor: not-allowed;
        }
        /* Diagonal translucent security watermark across entire PDF */
        .watermark-layer {
            position: absolute;
            inset: 0;
            z-index: 15;
            pointer-events: none;
            overflow: hidden;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(5, 1fr);
            align-items: center;
            justify-items: center;
        }
        .watermark-text {
            transform: rotate(-28deg);
            font-family: 'Poppins', sans-serif;
            font-size: 0.92rem;
            font-weight: 700;
            color: rgba(11, 61, 145, 0.14);
            white-space: nowrap;
            text-align: center;
            letter-spacing: 0.5px;
        }
        @media print {
            html, body, .viewer-stage, .viewer-iframe {
                display: none !important;
                visibility: hidden !important;
            }
        }
        @media (max-width: 768px) {
            .watermark-layer {
                grid-template-columns: repeat(2, 1fr);
            }
            .watermark-text {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
    <div class="viewer-topbar">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <a href="{{ route('study.pdf-library.index') }}" class="btn btn-sm btn-outline-light flex-shrink-0">
                <i class="fa-solid fa-arrow-left me-1"></i> Library
            </a>
            <div class="min-w-0">
                <div class="fw-bold text-truncate" style="font-family:'Poppins',sans-serif; font-size:0.95rem;">
                    <i class="fa-solid fa-file-pdf text-warning me-1"></i>{{ $pdf->title }}
                </div>
                <div class="small text-white-50 text-truncate" style="font-size:0.72rem;">
                    {{ $pdf->course?->course_name ?? 'Bharat SkillNova' }}
                    @if($pdf->subject_name) &bull; {{ $pdf->subject_name }} @endif
                    @if($pdf->chapter_name) &bull; {{ $pdf->chapter_name }} @endif
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <span class="badge rounded-pill d-none d-md-inline-flex align-items-center gap-1" style="background:#0F9D58;">
                <i class="fa-solid fa-shield-halved"></i> View Only &bull; Protected
            </span>
        </div>
    </div>

    <div class="viewer-stage">
        <!-- Invisible shield blocking Google Drive's top-right pop-out/external link icon -->
        <div class="drive-popout-shield" title="Download & Share disabled"></div>

        <!-- Translucent diagonal watermark: Bharat SkillNova + Student Name + Registration No -->
        <div class="watermark-layer" aria-hidden="true">
            @for($i = 0; $i < 15; $i++)
                <div class="watermark-text">
                    Bharat SkillNova &bull; {{ $student->full_name }} &bull; {{ $student->registration_no }}
                </div>
            @endfor
        </div>

        <!-- Embedded Google Drive Preview Viewer (no external link exposed to student UI) -->
        <iframe
            src="{{ $previewUrl }}"
            class="viewer-iframe"
            allow="autoplay"
            referrerpolicy="no-referrer">
        </iframe>
    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('keydown', function (e) {
            const k = (e.key || '').toLowerCase();
            if ((e.ctrlKey || e.metaKey) && ['c', 'p', 's', 'u', 'a'].includes(k)) {
                e.preventDefault();
                return false;
            }
            if (k === 'printscreen' || k === 'f12') {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>
