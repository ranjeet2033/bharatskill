<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>{{ $pdf->title }} - 3D Book PDF Viewer | Bharat SkillNova</title>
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
            height: 100dvh;
            overflow: hidden;
            background: #0f172a;
            font-family: 'Inter', sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .viewer-topbar {
            height: 56px;
            background: #0B3D91;
            border-bottom: 3px solid #FF8A00;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
            gap: 8px;
        }
        .viewer-stage {
            position: relative;
            width: 100%;
            height: calc(100vh - 56px);
            height: calc(100dvh - 56px);
            background: radial-gradient(circle at center, #1e293b 0%, #0b1120 100%);
            overflow: hidden;
            display: flex;
            flex-direction: column;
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

        /* 3D FlipBook Reader Stage */
        .book-viewport {
            position: relative;
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 56px;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }
        .book-viewport.is-zoomed {
            align-items: flex-start;
            justify-content: flex-start;
        }
        #bookContainer {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stf__parent {
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.08);
            border-radius: 6px;
        }
        .pf-page {
            position: relative;
            background: #ffffff;
            overflow: hidden;
        }
        .pf-page.--left {
            border-right: 1px solid #cbd5e1;
            box-shadow: inset -14px 0 24px -14px rgba(15, 23, 42, 0.28);
        }
        .pf-page.--right {
            border-left: 1px solid #cbd5e1;
            box-shadow: inset 14px 0 24px -14px rgba(15, 23, 42, 0.28);
        }
        .pf-page canvas {
            display: block;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        .pf-page-loading {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.82rem;
            background: #f8fafc;
            z-index: 2;
        }

        .book-nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 64px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(15, 23, 42, 0.78);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            z-index: 30;
            cursor: pointer;
            transition: background 0.15s;
        }
        .book-nav-arrow:hover:not(:disabled) {
            background: #FF8A00;
            border-color: #FF8A00;
        }
        .book-nav-arrow:disabled {
            opacity: 0.28;
            cursor: not-allowed;
        }
        .book-nav-arrow.prev { left: 12px; }
        .book-nav-arrow.next { right: 12px; }

        .book-bottombar {
            height: 52px;
            flex-shrink: 0;
            background: rgba(15, 23, 42, 0.96);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 16px;
        }
        .book-page-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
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
            font-size: 0.82rem;
            font-weight: 700;
            color: rgba(11, 61, 145, 0.13);
            white-space: nowrap;
            text-align: center;
            letter-spacing: 0.4px;
        }
        @media print {
            html, body, .viewer-stage, .viewer-iframe, .book-viewport {
                display: none !important;
                visibility: hidden !important;
            }
        }
        @media (max-width: 768px) {
            .viewer-topbar {
                height: 50px;
                padding: 0 8px;
            }
            .viewer-stage {
                height: calc(100vh - 50px);
                height: calc(100dvh - 50px);
            }
            .book-viewport {
                padding: 6px 6px;
            }
            .book-nav-arrow {
                width: 30px;
                height: 44px;
                font-size: 0.95rem;
                background: rgba(15, 23, 42, 0.58);
            }
            .book-nav-arrow.prev { left: 4px; }
            .book-nav-arrow.next { right: 4px; }
            .book-bottombar {
                height: 50px;
                gap: 8px;
                padding: 0 8px;
            }
            .book-page-pill {
                padding: 4px 10px;
                font-size: 0.78rem;
            }
            .watermark-layer {
                grid-template-columns: repeat(2, 1fr);
            }
            .watermark-text {
                font-size: 0.66rem;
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
            <a href="{{ $resolvedBackUrl }}" class="btn btn-sm btn-outline-light flex-shrink-0 px-2 px-sm-3">
                <i class="fa-solid fa-arrow-left"></i><span class="d-none d-sm-inline ms-1">Library</span>
            </a>
            <div class="min-w-0">
                <div class="fw-bold text-truncate" style="font-family:'Poppins',sans-serif; font-size:0.95rem;">
                    <i class="fa-solid fa-book-open text-warning me-1"></i>{{ $pdf->title }}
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
                    <button type="button" class="btn btn-outline-light" id="pdfZoomReset" title="Fit Book">Fit</button>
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
            <!-- 3D FlipBook Reader (StPageFlip + PDF.js Lazy Canvas) -->
            <div class="book-viewport" id="bookViewport">
                <button type="button" class="book-nav-arrow prev" id="prevSpreadBtn" title="Previous Page (Left Arrow)" disabled>
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div id="bookContainer">
                    <div class="text-white-50 small py-5 text-center" id="pdfLoadingState">
                        <div class="spinner-border text-warning mb-2" role="status"></div>
                        <div>Opening 3D book viewer...</div>
                    </div>
                </div>

                <button type="button" class="book-nav-arrow next" id="nextSpreadBtn" title="Next Page (Right Arrow)" disabled>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div class="book-bottombar">
                <button type="button" class="btn btn-sm btn-outline-light px-3" id="bottomPrevBtn" disabled>
                    <i class="fa-solid fa-chevron-left me-1"></i> Prev
                </button>
                <span class="book-page-pill" id="pdfPageInfo">Loading...</span>
                <div class="d-none d-sm-flex align-items-center gap-1 small">
                    <label for="jumpPageInput" class="text-white-50 mb-0">Go to:</label>
                    <input type="number" id="jumpPageInput" min="1" value="1" class="form-control form-control-sm text-center bg-dark text-white border-secondary" style="width:62px;">
                </div>
                <span class="small text-white-50 d-none d-lg-inline"><i class="fa-regular fa-hand-pointer me-1 text-warning"></i>Drag corner or click Next to flip 3D</span>
                <button type="button" class="btn btn-sm btn-warning fw-bold px-3 text-dark" id="bottomNextBtn" disabled>
                    Next <i class="fa-solid fa-chevron-right ms-1"></i>
                </button>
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
        <script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            (function () {
                const pdfUrl = {!! json_encode($previewUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) !!};
                const watermarkText = {!! json_encode($wmText, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) !!};
                const viewport = document.getElementById('bookViewport');
                const bookContainer = document.getElementById('bookContainer');
                const loadingState = document.getElementById('pdfLoadingState');
                const pageInfo = document.getElementById('pdfPageInfo');
                const jumpInput = document.getElementById('jumpPageInput');
                const prevArrow = document.getElementById('prevSpreadBtn');
                const nextArrow = document.getElementById('nextSpreadBtn');
                const prevBottom = document.getElementById('bottomPrevBtn');
                const nextBottom = document.getElementById('bottomNextBtn');
                const zoomInBtn = document.getElementById('pdfZoomIn');
                const zoomOutBtn = document.getElementById('pdfZoomOut');
                const zoomResetBtn = document.getElementById('pdfZoomReset');

                if (!window.pdfjsLib) {
                    if (loadingState) {
                        loadingState.innerHTML = '<div class="text-warning fw-bold">Unable to load secure book viewer right now. Please refresh the page.</div>';
                    }
                    return;
                }

                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                let pdfDoc = null;
                let pageFlip = null;
                let pageElements = [];
                let renderedPages = new Set();
                let renderingPages = new Set();
                let currentIndex = 0;
                let zoomFactor = 1.0;
                let pageW = 420;
                let pageH = 594;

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

                function updateNavUI(idx) {
                    if (!pdfDoc) return;
                    currentIndex = idx;
                    const isPortrait = pageFlip ? pageFlip.getOrientation() === 'portrait' : (window.innerWidth < 900);
                    const p1 = idx + 1;
                    const p2 = (!isPortrait && p1 + 1 <= pdfDoc.numPages) ? p1 + 1 : p1;

                    if (pageInfo) {
                        pageInfo.textContent = (p2 > p1)
                            ? `Pages ${p1}-${p2} / ${pdfDoc.numPages}`
                            : `Page ${p1} / ${pdfDoc.numPages}`;
                    }
                    if (jumpInput) {
                        jumpInput.max = pdfDoc.numPages;
                        jumpInput.value = p1;
                    }
                    const hasPrev = idx > 0;
                    const hasNext = p2 < pdfDoc.numPages;
                    [prevArrow, prevBottom].forEach(b => { if (b) b.disabled = !hasPrev; });
                    [nextArrow, nextBottom].forEach(b => { if (b) b.disabled = !hasNext; });
                }

                async function renderSinglePage(pageNum) {
                    if (!pdfDoc || pageNum < 1 || pageNum > pdfDoc.numPages) return;
                    if (renderedPages.has(pageNum) || renderingPages.has(pageNum)) return;
                    const el = pageElements[pageNum - 1];
                    if (!el) return;

                    renderingPages.add(pageNum);
                    try {
                        const page = await pdfDoc.getPage(pageNum);
                        const baseVp = page.getViewport({ scale: 1 });
                        const dpr = Math.min(window.devicePixelRatio || 1, 2.5);
                        const minSharpWidth = Math.max(pageW * dpr, window.innerWidth < 768 ? 900 : 1000);
                        const renderScale = minSharpWidth / baseVp.width;
                        const vp = page.getViewport({ scale: renderScale });

                        const canvas = el.querySelector('canvas');
                        canvas.width = Math.round(vp.width);
                        canvas.height = Math.round(vp.height);

                        await page.render({
                            canvasContext: canvas.getContext('2d'),
                            viewport: vp,
                        }).promise;

                        const loader = el.querySelector('.pf-page-loading');
                        if (loader) loader.remove();
                        renderedPages.add(pageNum);
                    } finally {
                        renderingPages.delete(pageNum);
                    }
                }

                function renderVisibleWindow(idx) {
                    const start = Math.max(1, idx);
                    const end = Math.min(pdfDoc.numPages, idx + 5);
                    for (let p = start; p <= end; p++) {
                        renderSinglePage(p);
                    }
                }

                async function initFlipBook(startIdx = 0) {
                    if (!pdfDoc) return;
                    if (pageFlip) {
                        try { pageFlip.destroy(); } catch (e) {}
                        pageFlip = null;
                    }
                    renderedPages.clear();
                    renderingPages.clear();
                    pageElements = [];

                    const firstPage = await pdfDoc.getPage(1);
                    const baseVp = firstPage.getViewport({ scale: 1 });
                    const isMobile = window.innerWidth < 900;
                    const availW = Math.max(280, viewport.clientWidth - (isMobile ? 14 : 132));
                    const availH = Math.max(300, viewport.clientHeight - (isMobile ? 14 : 28));
                    const maxSingleW = isMobile ? availW : (availW / 2);
                    const fitScale = Math.min(maxSingleW / baseVp.width, availH / baseVp.height);

                    pageW = Math.round(baseVp.width * fitScale * zoomFactor);
                    pageH = Math.round(baseVp.height * fitScale * zoomFactor);
                    viewport.classList.toggle('is-zoomed', zoomFactor > 1.05);

                    bookContainer.innerHTML = '';
                    const flipRoot = document.createElement('div');
                    flipRoot.id = 'flipbookRoot';

                    for (let p = 1; p <= pdfDoc.numPages; p++) {
                        const pageDiv = document.createElement('div');
                        pageDiv.className = 'pf-page';
                        pageDiv.style.width = pageW + 'px';
                        pageDiv.style.height = pageH + 'px';

                        const loader = document.createElement('div');
                        loader.className = 'pf-page-loading';
                        loader.textContent = `Page ${p}...`;

                        const canvas = document.createElement('canvas');
                        pageDiv.appendChild(loader);
                        pageDiv.appendChild(canvas);
                        pageDiv.appendChild(makeWatermarkOverlay());
                        flipRoot.appendChild(pageDiv);
                        pageElements.push(pageDiv);
                    }

                    bookContainer.appendChild(flipRoot);

                    if (window.St && window.St.PageFlip) {
                        pageFlip = new window.St.PageFlip(flipRoot, {
                            width: pageW,
                            height: pageH,
                            size: 'fixed',
                            minWidth: 220,
                            maxWidth: 1600,
                            minHeight: 280,
                            maxHeight: 2000,
                            drawShadow: true,
                            maxShadowOpacity: 0.48,
                            flippingTime: 650,
                            usePortrait: isMobile,
                            startZIndex: 10,
                            autoSize: false,
                            showCover: false,
                            mobileScrollSupport: zoomFactor > 1.05,
                            disableFlipByClick: zoomFactor > 1.05,
                            startPage: startIdx,
                        });

                        pageFlip.loadFromHTML(pageElements);
                        pageFlip.on('flip', (e) => {
                            const newIdx = typeof e.data === 'number' ? e.data : 0;
                            updateNavUI(newIdx);
                            renderVisibleWindow(newIdx);
                        });
                    }

                    updateNavUI(startIdx);
                    renderVisibleWindow(startIdx);
                }

                pdfjsLib.getDocument({ url: pdfUrl, withCredentials: true }).promise
                    .then(doc => {
                        pdfDoc = doc;
                        initFlipBook(0);
                    })
                    .catch(() => {
                        bookContainer.innerHTML = '<div class="text-center text-white-50 py-5"><i class="fa-solid fa-triangle-exclamation text-warning fs-2 mb-2 d-block"></i><div class="fw-bold text-white">Unable to open this PDF book.</div><div class="small">This file may be invalid or your session has expired.</div></div>';
                        if (pageInfo) pageInfo.textContent = 'Error';
                    });

                function goNext() {
                    if (pageFlip) pageFlip.flipNext();
                }
                function goPrev() {
                    if (pageFlip) pageFlip.flipPrev();
                }

                [prevArrow, prevBottom].forEach(b => b?.addEventListener('click', goPrev));
                [nextArrow, nextBottom].forEach(b => b?.addEventListener('click', goNext));

                jumpInput?.addEventListener('change', () => {
                    if (!pdfDoc || !pageFlip) return;
                    let target = parseInt(jumpInput.value || '1', 10);
                    target = Math.max(1, Math.min(pdfDoc.numPages, isNaN(target) ? 1 : target));
                    pageFlip.flip(target - 1);
                });

                zoomInBtn?.addEventListener('click', () => {
                    zoomFactor = Math.min(1.8, +(zoomFactor + 0.15).toFixed(2));
                    initFlipBook(currentIndex);
                });
                zoomOutBtn?.addEventListener('click', () => {
                    zoomFactor = Math.max(0.7, +(zoomFactor - 0.15).toFixed(2));
                    initFlipBook(currentIndex);
                });
                zoomResetBtn?.addEventListener('click', () => {
                    zoomFactor = 1.0;
                    initFlipBook(currentIndex);
                });

                document.addEventListener('keydown', (e) => {
                    if (document.activeElement === jumpInput) return;
                    if (e.key === 'ArrowRight') goNext();
                    if (e.key === 'ArrowLeft') goPrev();
                });

                let resizeTimer = null;
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(() => {
                        if (pdfDoc) initFlipBook(currentIndex);
                    }, 260);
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
