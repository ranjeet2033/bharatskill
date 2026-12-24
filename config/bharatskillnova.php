<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bharat SkillNova Destinations (One Central DB & Common Identity System)
    |--------------------------------------------------------------------------
    | In production, configure BSN_*_URL env vars to subdomains:
    |   BSN_PUBLIC_URL=https://www.bharatskillnova.com (Main Website & Portal)
    |   BSN_STUDENT_URL=https://student.bharatskillnova.com (Student Login)
    |   BSN_STUDY_URL=https://study.bharatskillnova.com (Unified Study + Mock Tests)
    |   BSN_VERIFY_URL=https://verify.bharatskillnova.com (Verification)
    | On local XAMPP, these fall back to local path routes automatically.
    */
    'student_host'  => env('BSN_STUDENT_HOST'),
    'mocktest_host' => env('BSN_MOCKTEST_HOST'),
    'study_host'    => env('BSN_STUDY_HOST'),
    'portal_host'   => env('BSN_PORTAL_HOST'),
    'verify_host'   => env('BSN_VERIFY_HOST'),

    'destinations' => [
        'public'            => env('BSN_PUBLIC_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/')),
        'portal'            => rtrim((string) env('BSN_PUBLIC_URL', env('APP_URL', 'http://localhost')), '/') . '/login',
        'study'             => env('BSN_STUDY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/study'),
        'study_login'       => env('BSN_STUDY_URL')
            ? rtrim((string) env('BSN_STUDY_URL'), '/') . '/mocktest/login'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mocktest/login',
        'learn'             => env('BSN_STUDY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/study'),
        'student'           => env('BSN_STUDENT_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student'),
        'student_dashboard' => env('BSN_STUDENT_URL')
            ? rtrim((string) env('BSN_STUDENT_URL'), '/') . '/student/dashboard'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student/dashboard',
        'student_coins'     => env('BSN_STUDENT_URL')
            ? rtrim((string) env('BSN_STUDENT_URL'), '/') . '/student/coins'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/student/coins',
        'mocktest'          => env('BSN_STUDY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/study'),
        'mocktest_login'    => env('BSN_STUDY_URL')
            ? rtrim((string) env('BSN_STUDY_URL'), '/') . '/mocktest/login'
            : rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/mocktest/login',
        'verify'            => env('BSN_VERIFY_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/check-certificate-marksheet'),
    ],
];
