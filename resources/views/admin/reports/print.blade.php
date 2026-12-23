<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1f2937; background: #f8fafc; padding: 20px; }
        .report-sheet { max-width: 1100px; margin: 0 auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 24px; }
        .report-header { border-bottom: 3px solid #0B3D91; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        table { font-size: 12px; }
        thead th { background: #0B3D91 !important; color: #ffffff !important; white-space: nowrap; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .report-sheet { border: none; padding: 0; max-width: 100%; }
            @page { size: A4 landscape; margin: 10mm; }
        }
    </style>
</head>
<body>
    <div class="no-print d-flex justify-content-between align-items-center mb-3" style="max-width:1100px;margin:0 auto;">
        <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">Back to Report</a>
        <button onclick="window.print()" class="btn btn-sm btn-primary fw-semibold">Print / Save as PDF</button>
    </div>
    <div class="report-sheet">
        <div class="report-header">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" alt="Bharat SkillNova" style="height:48px;width:auto;">
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color:#0B3D91;">{{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA DEVELOPMENT MISSION' }}</h1>
                    <div class="small text-muted">{{ $title }}</div>
                </div>
            </div>
            <div class="text-end small text-muted">
                <div>Generated: {{ now()->format('d M Y, h:i A') }}</div>
                <div>Total Rows: {{ count($rows) }}</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead>
                    <tr>
                        @foreach($headers as $h)
                            <th>{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" class="text-center text-muted py-4">No matching records found for selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
