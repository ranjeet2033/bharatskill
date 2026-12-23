# Bharat SkillNova — Operations, Backup, Staging & Production Checklist

## 1. Configurable Destinations (`.env`)
| Destination | Env Key | Local XAMPP Default | Production Target |
| :--- | :--- | :--- | :--- |
| Public Website | `BSN_PUBLIC_URL` | `APP_URL` (`/`) | `https://bharatskillnova.com` |
| Central ERP Portal | `BSN_PORTAL_URL` | `APP_URL/login` | `https://portal.bharatskillnova.com` |
| Student/Guest Learning | `BSN_LEARN_URL` | `APP_URL/mock-tests` | `https://learn.bharatskillnova.com` |
| Public Verification | `BSN_VERIFY_URL` | `APP_URL/check-certificate-marksheet` | `https://verify.bharatskillnova.com` |

## 2. Live Credentials & External Dependencies
- **Email (SMTP):** `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` (local demo uses `array` / log transport).
- **SMS / WhatsApp:** Configure provider API keys/endpoints in `Admin Settings` / `.env` (`NotificationDispatchService` runs in simulated/test transport locally until live credentials are entered).
- **Payment Gateway:** Razorpay / Cashfree merchant keys (`PaymentGatewayService` runs in sandbox mode locally until live merchant keys are configured).
- **Legal & Contact Sign-Off:** Final DPDP Act 2023 legal wording (`Privacy Policy`, `Terms`, `Cookie`, `Data Protection`, `Refund`, `Grievance`, `Data Deletion`, `Disclaimer`) and official contact phone/address require owner sign-off prior to launch.

## 3. Backup & Isolated Restore Verification Procedure
1. **Database Backup:** `mysqldump -u root bharatskill > backup_bharatskill_$(date +%Y%m%d).sql`
2. **Storage Backup:** Archive `storage/app/public` and private upload directories (`franchise_docs`, `study_materials`, `assignments`, `student_docs`).
3. **Isolated Restore Test:** Restore the SQL dump into disposable `bharatskill_test` (`mysql -u root bharatskill_test < backup.sql`) and run `php artisan test` against `bharatskill_test` (`phpunit.xml`) to confirm schema, migrations, and data integrity without touching live `bharatskill`.

## 4. Staging & Production Deployment Checklist
- Set `APP_ENV=production`, `APP_DEBUG=false`, strong `APP_KEY`, HTTPS `APP_URL`, and subdomain DNS + Apache/Nginx vhosts.
- Run `php artisan migrate --force`, `php artisan storage:link`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
- Configure queue worker (`php artisan queue:work`) for `DispatchChannelNotificationJob` and daily cron scheduler for backup/renewal reminders.
- Enable server error log monitoring (`storage/logs/laravel.log`) and review `AuditLog` (`/admin/audit-logs`) periodically.
