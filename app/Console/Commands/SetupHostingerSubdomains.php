<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupHostingerSubdomains extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'bsn:setup-subdomains
                            {--base= : Override base directory (defaults to Laravel base_path())}
                            {--subdomains=student,study,mocktest,portal,verify : Comma-separated subdomain folder names}
                            {--bridge : Force 2-file index.php + .htaccess bridge instead of directory symlink}';

    /**
     * The console command description.
     */
    protected $description = 'Link Hostinger subdomain folders (student, study, mocktest, portal, verify) to the single Laravel public/ directory without duplicating code.';

    public function handle(): int
    {
        $base = rtrim((string) ($this->option('base') ?: base_path()), DIRECTORY_SEPARATOR . '/');
        $publicDir = $base . DIRECTORY_SEPARATOR . 'public';

        if (!is_dir($publicDir)) {
            $this->error("Public directory not found at: {$publicDir}");
            return self::FAILURE;
        }

        $subdomains = array_filter(array_map('trim', explode(',', (string) $this->option('subdomains'))));
        $forceBridge = (bool) $this->option('bridge');

        foreach ($subdomains as $sub) {
            if (!preg_match('/^[a-z0-9_-]+$/i', $sub)) {
                $this->warn("Skipping invalid subdomain folder name: {$sub}");
                continue;
            }

            $target = $base . DIRECTORY_SEPARATOR . $sub;

            // Safety: never remove a directory that looks like a full codebase
            if (is_dir($target) && !is_link($target)) {
                if (is_dir($target . DIRECTORY_SEPARATOR . 'vendor') || is_dir($target . DIRECTORY_SEPARATOR . 'app')) {
                    $this->warn("Skipping '{$sub}' — contains application directories.");
                    continue;
                }
                File::deleteDirectory($target);
            } elseif (is_link($target) || file_exists($target)) {
                @unlink($target);
            }

            if (!$forceBridge && function_exists('symlink') && @symlink($publicDir, $target)) {
                $this->info("[SYMLINK] {$sub} -> public/");
                continue;
            }

            // Fallback: 2-file front-controller bridge (zero Laravel code duplication)
            File::ensureDirectoryExists($target);
            File::put($target . DIRECTORY_SEPARATOR . '.htaccess', $this->htaccessStub());
            File::put($target . DIRECTORY_SEPARATOR . 'index.php', $this->indexStub());

            // Link asset folders inside bridge if symlink() is enabled
            if (function_exists('symlink')) {
                foreach (['css', 'js', 'images', 'uploads', 'storage', 'favicon.ico', 'bsn-logo.png'] as $asset) {
                    $assetSrc = $publicDir . DIRECTORY_SEPARATOR . $asset;
                    $assetDst = $target . DIRECTORY_SEPARATOR . $asset;
                    if (file_exists($assetSrc) && !file_exists($assetDst)) {
                        @symlink($assetSrc, $assetDst);
                    }
                }
            }

            $this->info("[BRIDGE]  {$sub}/index.php + .htaccess created (points to parent Laravel app)");
        }

        $this->newLine();
        $this->line('Next: set BSN_STUDENT_HOST, BSN_STUDY_HOST, BSN_MOCKTEST_HOST, BSN_PORTAL_HOST, BSN_VERIFY_HOST and SESSION_DOMAIN in .env, then run: php artisan optimize:clear');

        return self::SUCCESS;
    }

    private function htaccessStub(): string
    {
        return <<<'HTACCESS'
<IfModule mod_rewrite.c>
    Options +FollowSymLinks -Indexes
    RewriteEngine On

    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HTACCESS;
    }

    private function indexStub(): string
    {
        return <<<'PHP'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->handleRequest(Request::capture());
PHP;
    }
}
