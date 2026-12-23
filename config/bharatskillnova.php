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
    'student_host'  => env('BSN_STUDENT_HOST'),
    'mocktest_host' => env('BSN_MOCKTEST_HOST'),
    'study_host'    => env('BSN_STUDY_HOST'),
    'portal_host'   => env('BSN_PORTAL_HOST'),
    'verify_host'   => env('BSN_VERIFY_HOST'),

    'destinations' => [
        'public'            => env('BSN_PUBLIC_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/')),
        'portal'            => env('BSN_PORTAL_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/login'),
        'learn'             => env('BSN_LEARN_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mock-tests'),
        'student'           => env('BSN_STUDENT_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student'),
        'student_dashboard' => env('BSN_STUDENT_URL')
            ? rtrim((string) env('BSN_STUDENT_URL'), '/') . '/student/dashboard'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student/dashboard',
        'student_coins'     => env('BSN_STUDENT_URL')
            ? rtrim((string) env('BSN_STUDENT_URL'), '/') . '/student/coins'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student/coins',
        'mocktest'          => env('BSN_MOCKTEST_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mock-tests'),
        'mocktest_login'    => env('BSN_MOCKTEST_URL')
            ? rtrim((string) env('BSN_MOCKTEST_URL'), '/') . '/mocktest/login'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mocktest/login',
        'study'             => env('BSN_STUDY_URL', env('BSN_MOCKTEST_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mock-tests')),
        'study_login'       => env('BSN_STUDY_URL')
            ? rtrim((string) env('BSN_STUDY_URL'), '/') . '/mocktest/login'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mocktest/login',
        'verify'            => env('BSN_VERIFY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/check-certificate-marksheet'),
    ],
];
