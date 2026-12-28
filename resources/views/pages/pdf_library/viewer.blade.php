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
            background: #1e293b;
            overflow: hidden;
        }
        .viewer-iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
            background: #f8fafc;
        }
        /* Blocks Google Drive top-right pop-out / download / open-in-new-tab icon */
        .drive-popout-shield {
            position: absolute;
            top: 0;
            right: 0;
            width: 96px;
            height: 68px;
            z-index: 25;
            background: transparent;
            cursor: not-allowed;
        }
        /* Scrollable PDF.js canvas container (view-only, no native download toolbar) */
        .pdfjs-scroll-container {
            position: relative;
            width: 100%;
            height: 100%;
            overflow-y: auto;
            overflow-x: auto;
            padding: 20px 12px 48px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            z-index: 5;
        }
        .pdfjs-page-wrap {
            position: relative;
            background: #fff;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
            border-radius: 4px;
            overflow: hidden;
            max-width: 100%;
        }
        .pdfjs-page-wrap canvas {
            display: block;
            max-width: 100%;
            height: auto !important;
            pointer-events: none;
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
            html, body, .viewer-stage, .viewer-iframe, .pdfjs-scroll-container {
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
    @php
        $wmText = $student
            ? "Bharat SkillNova • {$student->full_name} • {$student->registration_no}"
            : (!empty($viewerLabel) ? "Bharat SkillNova • {$viewerLabel} • View Only" : "Bharat SkillNova • Guest Viewer • View Only");
        $resolvedBackUrl = $backUrl ?? route('study.pdf-library.index');
        $usePdfJs = !empty($isUploadedPdf);
    @endphp

    <div class="viewer-topbar">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <a href="{{ $resolvedBackUrl }}" class="btn btn-sm btn-outline-light flex-shrink-0">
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
            @if($usePdfJs)
                <div class="btn-group btn-group-sm" role="group" aria-label="Zoom controls">
                    <button type="button" class="btn btn-outline-light" id="pdfZoomOut" title="Zoom Out"><i class="fa-solid fa-minus"></i></button>
                    <span class="btn btn-outline-light disabled font-monospace" id="pdfPageInfo" style="min-width:74px;">Loading...</span>
                    <button type="button" class="btn btn-outline-light" id="pdfZoomIn" title="Zoom In"><i class="fa-solid fa-plus"></i></button>
                </div>
            @endif
            <span class="badge rounded-pill d-none d-md-inline-flex align-items-center gap-1" style="background:#0F9D58;">
                <i class="fa-solid fa-shield-halved"></i> View Only &bull; No Download
            </span>
        </div>
    </div>

    <div class="viewer-stage">
        @if($usePdfJs)
            <!-- View-Only PDF.js Canvas Renderer (No native PDF toolbar, no download button, works on mobile & desktop) -->
            <div class="pdfjs-scroll-container" id="pdfjsContainer">
                <div class="text-white-50 small py-5 text-center" id="pdfLoadingState">
                    <div class="spinner-border text-warning mb-2" role="status"></div>
                    <div>Loading secure view-only PDF...</div>
                </div>
            </div>
        @else
            <!-- Invisible shield blocking Google Drive's top-right pop-out/external link/download icon -->
            <div class="drive-popout-shield" title="Download & Share disabled"></div>

            <!-- Translucent diagonal watermark -->
            <div class="watermark-layer" aria-hidden="true">
                @for($i = 0; $i < 15; $i++)
                    <div class="watermark-text">{{ $wmText }}</div>
                @endfor
            </div>

            <!-- Embedded Google Drive Preview Viewer (no external link exposed to student UI) -->
            <iframe
                src="{{ $previewUrl }}"
                class="viewer-iframe"
                allow="autoplay"
                referrerpolicy="no-referrer">
            </iframe>
        @endif
    </div>

    @if($usePdfJs)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            (function () {
                const pdfUrl = {!! json_encode($previewUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) !!};
                const watermarkText = {!! json_encode($wmText, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) !!};
                const container = document.getElementById('pdfjsContainer');
                const loadingState = document.getElementById('pdfLoadingState');
                const pageInfo = document.getElementById('pdfPageInfo');
                const zoomInBtn = document.getElementById('pdfZoomIn');
                const zoomOutBtn = document.getElementById('pdfZoomOut');

                if (!window.pdfjsLib) {
                    if (loadingState) {
                        loadingState.innerHTML = '<div class="text-warning fw-bold">Unable to load secure PDF viewer right now. Please refresh the page.</div>';
                    }
                    return;
                }

                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                let pdfDoc = null;
                let currentScale = window.innerWidth < 768 ? 1.0 : 1.3;
                let renderGeneration = 0;

                function makeWatermarkOverlay() {
                    const layer = document.createElement('div');
                    layer.className = 'watermark-layer';
                    layer.setAttribute('aria-hidden', 'true');
                    for (let i = 0; i < 12; i++) {
                        const span = document.createElement('div');
                        span.className = 'watermark-text';
                        span.textContent = watermarkText;
                        layer.appendChild(span);
                    }
                    return layer;
                }

                async function renderAllPages() {
                    if (!pdfDoc) return;
                    const gen = ++renderGeneration;
                    container.innerHTML = '';
                    const dpr = Math.min(window.devicePixelRatio || 1, 2);
                    const maxDisplayWidth = Math.max(280, container.clientWidth - 28);

                    for (let num = 1; num <= pdfDoc.numPages; num++) {
                        if (gen !== renderGeneration) return;
                        const page = await pdfDoc.getPage(num);
                        const baseVp = page.getViewport({ scale: 1 });
                        const fitScale = Math.min(currentScale, maxDisplayWidth / baseVp.width);
                        const cssVp = page.getViewport({ scale: fitScale });
                        const renderVp = page.getViewport({ scale: fitScale * dpr });

                        const wrap = document.createElement('div');
                        wrap.className = 'pdfjs-page-wrap';
                        wrap.style.width = Math.round(cssVp.width) + 'px';

                        const canvas = document.createElement('canvas');
                        canvas.width = Math.round(renderVp.width);
                        canvas.height = Math.round(renderVp.height);
                        canvas.style.width = Math.round(cssVp.width) + 'px';
                        canvas.style.height = Math.round(cssVp.height) + 'px';

                        wrap.appendChild(canvas);
                        wrap.appendChild(makeWatermarkOverlay());
                        container.appendChild(wrap);

                        await page.render({
                            canvasContext: canvas.getContext('2d'),
                            viewport: renderVp,
                        }).promise;
                    }

                    if (pageInfo) {
                        pageInfo.textContent = pdfDoc.numPages + (pdfDoc.numPages === 1 ? ' page' : ' pages');
                    }
                }

                pdfjsLib.getDocument({ url: pdfUrl, withCredentials: true }).promise
                    .then(doc => {
                        pdfDoc = doc;
                        renderAllPages();
                    })
                    .catch(() => {
                        container.innerHTML = '<div class="text-center text-white-50 py-5"><i class="fa-solid fa-triangle-exclamation text-warning fs-2 mb-2 d-block"></i><div class="fw-bold text-white">Unable to display this PDF.</div><div class="small">This file may be invalid or your session has expired.</div></div>';
                        if (pageInfo) pageInfo.textContent = 'Error';
                    });

                zoomInBtn?.addEventListener('click', () => {
                    currentScale = Math.min(2.6, +(currentScale + 0.2).toFixed(2));
                    renderAllPages();
                });
                zoomOutBtn?.addEventListener('click', () => {
                    currentScale = Math.max(0.6, +(currentScale - 0.2).toFixed(2));
                    renderAllPages();
                });
            })();
        </script>
    @endif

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
