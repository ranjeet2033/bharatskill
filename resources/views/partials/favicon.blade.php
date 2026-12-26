@php
    $bsnFaviconUrl = $instituteSettings['favicon_url'] ?? (asset('images/bsn-favicon.png') . '?v=bsn2026');
    $bsnIcoUrl = asset('favicon.ico') . '?v=bsn2026';
@endphp
<link rel="icon" type="image/png" sizes="192x192" href="{{ $bsnFaviconUrl }}">
<link rel="icon" type="image/x-icon" href="{{ $bsnIcoUrl }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ $bsnIcoUrl }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $bsnFaviconUrl }}">
