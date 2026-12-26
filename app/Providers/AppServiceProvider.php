<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ensure BaconQrCode, DASPRiD Enum & SimpleSoftwareIO are autoloaded cleanly
        spl_autoload_register(function ($class) {
            $base = base_path('vendor');
            if (str_starts_with($class, 'BaconQrCode\\')) {
                $file = $base . '/bacon/bacon-qr-code/src/' . str_replace('\\', '/', substr($class, 12)) . '.php';
                if (file_exists($file)) require_once $file;
            }
            if (str_starts_with($class, 'DASPRiD\\Enum\\')) {
                $file = $base . '/dasprid/enum/src/' . str_replace('\\', '/', substr($class, 13)) . '.php';
                if (file_exists($file)) require_once $file;
            }
            if (str_starts_with($class, 'SimpleSoftwareIO\\QrCode\\')) {
                $file = $base . '/simplesoftwareio/simple-qrcode/src/' . str_replace('\\', '/', substr($class, 24)) . '.php';
                if (file_exists($file)) require_once $file;
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $req = request();
            $cachedSettings = $req ? $req->attributes->get('bsn_composer_settings') : null;

            if ($cachedSettings === null) {
                try {
                    $dbSettings = Cache::remember('bsn_institute_settings', 300, function () {
                        return Schema::hasTable('settings') ? Setting::getAllKeyValues() : [];
                    });
                } catch (\Throwable $e) {
                    $dbSettings = [];
                }

                $defaults = [
                    'institute_name'      => 'BHARAT SKILLNOVA',
                    'site_name'           => 'BHARAT SKILLNOVA',
                    'parent_foundation'   => 'BHARAT SKILLNOVA DEVELOPMENT MISSION',
                    'corporate_cin'       => 'U85499DL2026NPL000001',
                    'institute_tagline'   => 'Learn Skills. Build Bharat.',
                    'site_tagline'        => 'Skilled India • Stronger Bharat',
                    'contact_phone'       => '+91 98765 43210',
                    'helpline_phone'      => '+91 98765 43210',
                    'whatsapp_number'     => '919876543210',
                    'corporate_address'   => 'New Delhi, India',
                    'corporate_office'    => 'New Delhi, India',
                    'contact_email'       => 'info@bharatskillnova.com',
                    'official_email'      => 'support@bharatskillnova.com',
                    'website'             => 'https://bharatskillnova.com',
                    'institute_logo'      => 'images/bsn-logo.png',
                    'receipt_prefix'      => 'BSN-RCP',
                    'certificate_prefix'  => 'BSN/CERT',
                    'marksheet_prefix'    => 'BSN/MS',
                    'currency_symbol'     => '₹',
                    'affiliation_text'    => 'Skill Development • Education • Digital Platform',
                    'academic_session'    => '2026-2027',
                    'admin_upi_id'        => 'bharatskillnova@upi',
                    'admin_upi_name'      => 'BHARAT SKILLNOVA',
                    'admin_qr_code'       => null,
                    'admin_bank_name'     => 'State Bank of India',
                    'admin_bank_account_no'=> '38491028472',
                    'admin_bank_ifsc'     => 'SBIN0001234',
                    'admin_bank_holder'   => 'BHARAT SKILLNOVA DEVELOPMENT MISSION',
                ];

                $merged = array_merge($defaults, $dbSettings);

                $resolveSettingMedia = function (?string $path, ?string $fallback = null): ?string {
                    if (!empty($path)) {
                        if (file_exists(public_path($path))) {
                            return asset($path);
                        }
                        if (file_exists(public_path('storage/' . $path)) || file_exists(storage_path('app/public/' . $path))) {
                            return asset('storage/' . $path);
                        }
                    }
                    return $fallback ? asset($fallback) : null;
                };

                $merged['logo_url'] = $resolveSettingMedia($merged['institute_logo'] ?? 'images/bsn-logo.png', 'images/bsn-logo.png');

                $rawFavicon = $merged['institute_favicon'] ?? null;
                if ($rawFavicon === 'images/bsn-logo.png') {
                    $rawFavicon = null;
                }
                $merged['favicon_url'] = $resolveSettingMedia(
                    $rawFavicon,
                    file_exists(public_path('images/bsn-favicon.png')) ? 'images/bsn-favicon.png' : 'favicon.ico'
                ) . '?v=bsn2026';

                // Authority & Staff Signatures, Positions & Head Office Staff Logo
                $merged['staff_signatory_name'] = $merged['staff_signatory_name'] ?? 'Academic Staff';
                $merged['staff_position'] = $merged['staff_position'] ?? 'Academic Coordinator';
                $merged['staff_signature_url'] = $resolveSettingMedia($merged['staff_signature'] ?? null, 'images/exam-controller-signature.png');

                $merged['upper_admin_name'] = $merged['upper_admin_name'] ?? 'Exam Controller';
                $merged['upper_admin_position'] = $merged['upper_admin_position'] ?? 'Controller of Examinations';
                $merged['upper_admin_signature_url'] = $resolveSettingMedia(
                    !empty($merged['upper_admin_signature']) ? $merged['upper_admin_signature'] : ($merged['exam_controller_signature'] ?? null),
                    'images/exam-controller-signature.png'
                );

                $merged['head_office_signatory_name'] = $merged['head_office_signatory_name']
                    ?? ($merged['authorized_signatory_name'] ?? 'Authorised Signatory');
                $merged['head_office_position'] = $merged['head_office_position'] ?? 'Director / Head Office';
                $merged['head_office_signature_url'] = $resolveSettingMedia(
                    !empty($merged['head_office_signature']) ? $merged['head_office_signature'] : ($merged['authorized_signature'] ?? null),
                    'images/deepak-kumar-signature.png'
                );

                $merged['head_office_staff_name'] = $merged['head_office_staff_name'] ?? 'Head Office Staff';
                $merged['head_office_staff_position'] = $merged['head_office_staff_position'] ?? 'Head Office Executive';
                $merged['head_office_staff_logo_url'] = $resolveSettingMedia($merged['head_office_staff_logo'] ?? null, null);
                $merged['head_office_staff_signature_url'] = $resolveSettingMedia($merged['head_office_staff_signature'] ?? null, null);

                $merged['seal_url'] = $resolveSettingMedia($merged['institute_seal'] ?? null, 'images/bsn-logo.png');

                $cachedSettings = $merged;
                if ($req) {
                    $req->attributes->set('bsn_composer_settings', $cachedSettings);
                }
            }

            $studentLoginUrl = config('bharatskillnova.student_host')
                ? config('bharatskillnova.destinations.student')
                : route('student.login');
            $studyPortalUrl = config('bharatskillnova.study_host')
                ? config('bharatskillnova.destinations.study')
                : route('study.index');
            $verifyPortalUrl = config('bharatskillnova.verify_host')
                ? config('bharatskillnova.destinations.verify')
                : route('verify.certificate');

            $studentSelfRegEnabled = ($cachedSettings['student_self_registration_enabled'] ?? '0') === '1';

            $view->with('instituteSettings', $cachedSettings)
                 ->with('studentLoginUrl', $studentLoginUrl)
                 ->with('studyPortalUrl', $studyPortalUrl)
                 ->with('verifyPortalUrl', $verifyPortalUrl)
                 ->with('studentSelfRegEnabled', $studentSelfRegEnabled);
        });
    }
}
