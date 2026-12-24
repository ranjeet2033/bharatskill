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

                $logoPath = $merged['institute_logo'] ?? 'images/bsn-logo.png';
                if (file_exists(public_path($logoPath))) {
                    $merged['logo_url'] = asset($logoPath);
                } elseif (file_exists(public_path('storage/' . $logoPath))) {
                    $merged['logo_url'] = asset('storage/' . $logoPath);
                } elseif (file_exists(storage_path('app/public/' . $logoPath))) {
                    $merged['logo_url'] = asset('storage/' . $logoPath);
                } else {
                    $merged['logo_url'] = asset('images/bsn-logo.png');
                }

                $favPath = $merged['institute_favicon'] ?? null;
                if (!empty($favPath)) {
                    if (file_exists(public_path($favPath))) {
                        $merged['favicon_url'] = asset($favPath);
                    } elseif (file_exists(public_path('storage/' . $favPath))) {
                        $merged['favicon_url'] = asset('storage/' . $favPath);
                    } elseif (file_exists(storage_path('app/public/' . $favPath))) {
                        $merged['favicon_url'] = asset('storage/' . $favPath);
                    }
                }

                if (empty($merged['favicon_url'])) {
                    $merged['favicon_url'] = file_exists(public_path('favicon.ico')) ? asset('favicon.ico') : ($merged['logo_url'] ?? asset('images/bsn-logo.png'));
                }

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
