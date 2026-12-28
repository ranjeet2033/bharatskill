<?php

$appUrl = rtrim((string) env('APP_URL', 'http://localhost'), '/');
$appHost = parse_url($appUrl, PHP_URL_HOST);

$extractExternalHost = static function (?string $explicitHost, ?string $url) use ($appHost): ?string {
    if (!empty($explicitHost)) {
        return trim($explicitHost);
    }
    if (!empty($url)) {
        $host = parse_url(trim($url), PHP_URL_HOST);
        if (!empty($host) && strtolower($host) !== strtolower((string) $appHost)) {
            return $host;
        }
    }
    return null;
};

$studentUrl = env('BSN_STUDENT_URL');
$studyUrl   = env('BSN_STUDY_URL');
$portalUrl  = env('BSN_PORTAL_URL');
$verifyUrl  = env('BSN_VERIFY_URL');

$resolvedStudyBase = $studyUrl
    ? rtrim((string) $studyUrl, '/')
    : $appUrl . '/study';
$resolvedStudentBase = $studentUrl
    ? rtrim((string) $studentUrl, '/')
    : $appUrl . '/student';
$resolvedVerifyBase = $verifyUrl
    ? rtrim((string) $verifyUrl, '/')
    : $appUrl . '/check-certificate-marksheet';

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
    'student_host'  => $extractExternalHost(env('BSN_STUDENT_HOST'), $studentUrl),
    'mocktest_host' => env('BSN_MOCKTEST_HOST'),
    'study_host'    => $extractExternalHost(env('BSN_STUDY_HOST'), $studyUrl),
    'portal_host'   => $extractExternalHost(env('BSN_PORTAL_HOST'), $portalUrl),
    'verify_host'   => $extractExternalHost(env('BSN_VERIFY_HOST'), $verifyUrl),

    'destinations' => [
        'public'            => env('BSN_PUBLIC_URL', $appUrl),
        'portal'            => rtrim((string) env('BSN_PUBLIC_URL', $appUrl), '/') . '/login',
        'study'             => $resolvedStudyBase,
        'study_login'       => $studyUrl
            ? $resolvedStudyBase . '/mocktest/login'
            : $appUrl . '/mocktest/login',
        'learn'             => $resolvedStudyBase,
        'student'           => $resolvedStudentBase,
        'student_dashboard' => $studentUrl
            ? $resolvedStudentBase . '/student/dashboard'
            : $appUrl . '/student/dashboard',
        'student_coins'     => $studentUrl
            ? $resolvedStudentBase . '/student/coins'
            : $appUrl . '/student/coins',
        'mocktest'          => $resolvedStudyBase,
        'mocktest_login'    => $studyUrl
            ? $resolvedStudyBase . '/mocktest/login'
            : $appUrl . '/mocktest/login',
        'verify'            => $resolvedVerifyBase,
    ],
];
