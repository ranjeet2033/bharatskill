# Bharat SkillNova — Live Server Deployment Guide

**Project Path (Local):** `c:\xampp\htdocs\bharatskill`  
**Stack:** Laravel `12.70.0` | PHP `>= 8.2` | MySQL `8.0+` / MariaDB `10.6+`

---

## 1. Server Requirements
Ensure your hosting server (VPS, Cloud, or cPanel/Hostinger) has:
- **PHP `8.2` or `8.3`** with extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`
- **MySQL / MariaDB** (1 database + user with full privileges)
- **SSL Certificate (HTTPS)** enabled for your domain
- **Composer** (optional on server if uploading `vendor/` from local)

---

## 2. Files to Upload (Zip / Git / SFTP)
Upload the project files from `c:\xampp\htdocs\bharatskill` to your server (e.g. `/var/www/bharatskill` on VPS, or `/home/username/bharatskill` on cPanel — **outside `public_html`** for security).

**Exclude before zipping/uploading:**
- `.env` (create fresh production `.env` on server)
- `.git/`
- `node_modules/`
- `storage/logs/*.log`
- `storage/framework/cache/*`, `storage/framework/sessions/*`, `storage/framework/views/*`

> **Note:** If you do not have SSH/Composer on shared hosting, **include** the `vendor/` folder in your upload zip.

---

## 3. Production `.env` Configuration
Copy `.env.example` to `.env` on the server and configure:

```env
APP_NAME="Bharat SkillNova Development Mission"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://bharatskillnova.com

# Optional Subdomain Routing (if DNS subdomains are configured)
BSN_PUBLIC_URL=https://bharatskillnova.com
BSN_PORTAL_URL=https://portal.bharatskillnova.com
BSN_LEARN_URL=https://learn.bharatskillnova.com
BSN_MOCKTEST_URL=https://mocktest.bharatskillnova.com
BSN_VERIFY_URL=https://verify.bharatskillnova.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_live_db_name
DB_USERNAME=your_live_db_user
DB_PASSWORD=your_strong_db_password

SESSION_DRIVER=database
SESSION_LIFETIME=120
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-user
MAIL_PASSWORD=your-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="info@bharatskillnova.com"
MAIL_FROM_NAME="Bharat SkillNova Development Mission"
```

---

## 4. Database Setup (Two Options)

### Option A — Fresh Production Install (Recommended for Clean Launch)
Run migrations and seeders on the server:
```bash
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
```
> **IMPORTANT:** Immediately after seeding, log in to Super Admin (`/login`) and **change all default passwords** (`superadmin@bharatskillnova.com`, `academy@bharatskillnova.com`, `owner@bharatskillnova.com`, `faculty@bharatskillnova.com`, `exam@bharatskillnova.com`, `support@bharatskillnova.com`, `student@bharatskillnova.com`).

### Option B — Migrate Existing Local Database
1. Export local `bharatskill` database from phpMyAdmin (`http://localhost/phpmyadmin`) as `.sql`.
2. Import that `.sql` into the server's MySQL database.
3. Also copy `storage/app/public/` (uploaded photos, logos, mohar/signatures, study materials, certificates) to the server's `storage/app/public/`.
4. On the server run:
```bash
php artisan key:generate --force
php artisan migrate --force
```

---

## 5. Web Root & Virtual Host Setup

> **CRITICAL:** The web root (DocumentRoot) **MUST** point to the **`public/`** folder, NOT the project root.

### Option A — cPanel / Hostinger Shared Hosting
1. Place the project in `/home/username/bharatskill` (above `public_html`).
2. Either point your domain's Document Root to `/home/username/bharatskill/public`, OR point `public_html` as a symlink to `/home/username/bharatskill/public`.
3. Run `php artisan storage:link` via Terminal (if symlink is blocked by shared hosting, the built-in `/storage/{path}` fallback route in `routes/web.php` still serves files safely).

### Option B — Ubuntu VPS (Nginx)
```nginx
server {
    listen 80;
    server_name bharatskillnova.com www.bharatskillnova.com portal.bharatskillnova.com learn.bharatskillnova.com student.bharatskillnova.com mocktest.bharatskillnova.com verify.bharatskillnova.com;
    root /var/www/bharatskill/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;
    client_max_body_size 25M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Enable HTTPS with Let's Encrypt:
```bash
sudo certbot --nginx -d bharatskillnova.com -d www.bharatskillnova.com
```

---

## 6. Permissions, Storage Link & Cache Optimization
Run inside the project root on the server:
```bash
chmod -R 775 storage bootstrap/cache
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 7. Cron & Queue Worker
Add Laravel Scheduler to server crontab (`crontab -e`):
```cron
* * * * * cd /var/www/bharatskill && php artisan schedule:run >> /dev/null 2>&1
```
If using queued emails/notifications (`QUEUE_CONNECTION=database`), run a Supervisor worker:
```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

---

## 8. Post-Deployment Smoke Checklist
- [ ] Homepage (`/`), `/courses`, `/frenchise`, `/check-certificate-marksheet`, `/mock-tests` return **HTTP 200** over **HTTPS**
- [ ] `.env` is NOT accessible publicly (`https://your-domain/.env` returns 403/404)
- [ ] `APP_DEBUG=false` in `.env`
- [ ] Logo, Mohar/Seal, and Signatures uploaded/verified in `/admin/settings`
- [ ] Cash-Only / Coin mode active (`online_payment_enabled = 0`) unless merchant keys are enabled
- [ ] All default demo passwords rotated
- [ ] Automated daily MySQL backup + `storage/app/public` backup scheduled
