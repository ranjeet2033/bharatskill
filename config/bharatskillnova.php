<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bharat SkillNova Destinations (One Central DB & Common Identity System)
    |--------------------------------------------------------------------------
    | In production, configure BSN_*_URL env vars to subdomains:
    |   BSN_PUBLIC_URL=https://bharatskillnova.com
    |   BSN_PORTAL_URL=https://portal.bharatskillnova.com
    |   BSN_LEARN_URL=https://learn.bharatskillnova.com
    |   BSN_VERIFY_URL=https://verify.bharatskillnova.com
    | On local XAMPP, these fall back to local path routes automatically.
    */
    'destinations' => [
        'public' => env('BSN_PUBLIC_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/')),
        'portal' => env('BSN_PORTAL_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/login'),
        'learn'  => env('BSN_LEARN_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mock-tests'),
        'verify' => env('BSN_VERIFY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/check-certificate-marksheet'),
    ],
];
