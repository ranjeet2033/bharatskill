<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Card - {{ $student->full_name }} ({{ $student->roll_no ?? $student->registration_no }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f1f5f9;
            margin: 0;
            padding: 24px 12px;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .no-print-toolbar {
            width: 100%;
            max-width: 740px;
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print, .no-print-toolbar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-toolbar no-print">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary px-3 py-2 font-monospace">STUDENT IDENTITY CARD (CR80)</span>
            <span class="text-muted small">ID: <strong>{{ $student->roll_no ?? $student->registration_no }}</strong></span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm" style="background-color: #0B3D91; border-color: #0B3D91;">
                <i class="fa-solid fa-print me-1"></i> Print / Save PDF
            </button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if($student->admissions && $student->admissions->count() > 1)
    <div class="w-100 no-print mb-3" style="max-width: 740px;">
        <div class="card border-0 shadow-sm bg-white rounded-3">
            <div class="card-body p-2 d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-bold text-dark me-1"><i class="fa-solid fa-layer-group text-primary me-1"></i>Switch Course ID Card:</span>
                @foreach($student->admissions as $adm)
                    @php $isSelected = ($admission && $admission->id == $adm->id); @endphp
                    <a href="?admission_id={{ $adm->id }}"
                       class="btn btn-sm {{ $isSelected ? 'btn-primary fw-bold text-white shadow-sm' : 'btn-outline-secondary' }} rounded-pill px-3 py-1 text-decoration-none">
                        <i class="fa-solid fa-graduation-cap me-1"></i>
                        {{ $adm->course?->course_name ?? 'Course #' . $adm->id }}
                        <span class="badge {{ $isSelected ? 'bg-light text-primary' : 'bg-secondary' }} ms-1 font-monospace">{{ $adm->admission_no }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @include('partials.documents.student_id_card_template', [
        'student'     => $student,
        'centre'      => $centre,
        'admission'   => $admission,
        'previewMode' => 'published',
    ])

</body>
</html>
