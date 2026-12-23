# Bharat SkillNova Development Mission — Final Acceptance & Handover Package

**Project:** Bharat SkillNova Development Mission  
**Workspace:** `c:\xampp\htdocs\bharatskill`  
**Stack:** Laravel `12.70.0` | PHP `8.2.12` | MySQL (`bharatskill` live / `bharatskill_test` isolated QA)  
**Active Routes:** `466` | **Migrations:** `43` | **Models:** `59` | **Policies:** `5` | **Services:** `7`

---

## 1. Feature-Wise Completion Checklist (Mapped to All 4 Source Documents)

**Status Legend:**
- **Verified working** — Verified by automated test (`bharatskill_test`) and/or browser QA (`320px`–`1440px`).
- **Implemented but unverified** — Code/routes exist, not individually exercised in this pass.
- **Pending external input** — Waiting on owner-approved wording, live credentials, DNS, or commercial quote values.
- **Retired from delivery** — Unrequested commercial/legacy feature disabled/removed from active routes & UI.

| Requirement | Source Document | Status | Evidence / Exact Reason |
| :--- | :--- | :--- | :--- |
| Brand System (`#0B3D91`, `#FF8A00`, `#0F9D58`, `#F8FAFC`, `#1F2937`, Poppins/Inter, BSN logo) | PDF §1, PRD §9 | **Verified working** | `layouts/app.blade.php`, `bsn-public.css`, `bsn-admin.css`; `BharatSkillNovaTest` + browser QA |
| Public Home Page (Hero, 4 platform cards, categories, franchise strip, quick access, footer) | PDF Ref 2 & §4, PRD §2, Menu TXT | **Verified working** | `pages/home.blade.php`; fixed empty course `<h4>` titles; 200 OK at `390px` & `1440px` |
| Courses Listing & Course Detail (search, categories, syllabus, marks, issuer, enquiry) | PRD §2 & §8, Menu TXT | **Verified working** | `pages/courses/index.blade.php`, `show.blade.php`; category filter & enquiry verified in browser |
| Student Login & Academy Login (pre-login reference designs + mobile-first forms) | PDF Ref 4 & 5 | **Verified working** | `pages/student-login.blade.php`, `centre-login.blade.php`; `320px`/`390px`/`1440px` verified |
| Study Website + Guest Login + Free Mock Tests (timer, palette, autosave, rank, idempotency) | PDF Ref 3 & §5 | **Verified working** | `PublicMockTestController`, `MockTestExamCertificateDemoTest` (`Demo 1`), browser player QA (`320px`/`390px`/`768px`) |
| Franchise 9-Step Workflow (Apply, Docs, Missing-Doc Upload, Approve, Agreement, Fee, Code, Training, Activate, Idempotency) | PRD §7, PDF §7 | **Verified working** | `RolesAndFranchiseWorkflowTest`, `FranchiseToAcademyDemoTest`, `/franchise-status` browser QA |
| Centre Locator, Info Pages, Contact, FAQs, News/Notices, Downloads | PRD §2, Menu TXT | **Verified working** | `PublicMenuAndComplianceTest` (35 routes 200 OK), `OperationalModulesCompletenessTest`, browser QA |
| 7 Authenticated Panels + Role-Based Permissions & Policies | Roles TXT §1–7, PDF §6 | **Verified working** | `RolesAndFranchiseWorkflowTest`, `IdentityAndMultiTeacherIsolationTest`, browser QA across all 7 panels |
| Academy A/B & Multi-Teacher Batch Isolation (lists, attendance, materials, grading, receipts) | Roles TXT, PDF §6 | **Verified working** | `AcademyDailyOperationsTest`, `AcademyLmsBatchIsolationTest`, `IdentityAndMultiTeacherIsolationTest` |
| Academy Daily Operations (Enquiry → Admission → Batch → Partial Fee → Printable Receipt → Student Balance) | PRD §4–5, PDF §7 | **Verified working** | `FranchiseToAcademyDemoTest` + `centre/fees/receipts/54` (`390px` responsive fix verified) |
| Formal Exams (Schedule, Question Bank, Admit Card, Draft Protection, Publish, Marksheet, Recheck) | Roles TXT §6, PRD §8 | **Verified working** | `MockTestExamCertificateDemoTest` (`Demo 2`), `StudentAcademicController` draft protection |
| Certificates (Unique ID, QR Verification, Issuer Separation, Revocation, Privacy Mask) | PRD §8, PDF §7 | **Verified working** | `MockTestExamCertificateDemoTest` (`Demo 3`: active vs revoked + private PII hidden) |
| CMS, Support Desk Lifecycle, Filtered Reports & CSV Exports, Audit Logs | PRD §3, Roles TXT | **Verified working** | `OperationalModulesCompletenessTest` + Support ticket reply verified on `390px` mobile |
| DPDP Act 2023 Forms (Grievance & Data Deletion Persistence) | Roles TXT, PDF §8 | **Verified working** | `PublicMenuAndComplianceTest` (`enquiries` table persistence) |
| Notifications (Email, SMS, WhatsApp) | Roles TXT, PDF §7 | **Verified working (Test Transport)** / **Pending external input (Live Creds)** | `NotificationDispatchServiceTest` passes (`4/4`) on test transport; live SMTP/SMS/WhatsApp keys needed for production |
| DPDP Policy Legal Wording & Official Contact Details | PDF §8, Roles TXT | **Pending external input** | Templates & routes live (`200 OK`), final legal wording & contact info require owner sign-off |
| Subdomain Routing (`bharatskillnova.com`, `portal.`, `learn.`, `verify.`) | PDF §3, Roles TXT | **Pending external input** | Configurable via `config/bharatskillnova.php` (`BSN_*_URL`); requires production DNS & vhost setup |
| Digital Store (`/store/*`) & Paid Mock-Test Checkout | *(Unrequested)* | **Retired from delivery** | Removed from `routes/web.php` & UI (`404` verified by `CommercialRetirementTest`); 0-row tables preserved |
| Legacy Branding (`Tech Era`, `Drishti`, unsupported ISO/third-party badges) | PDF §1 & §10 | **Retired from delivery** | Removed `tech-era-*` & `drishti-*` assets, cleaned document/ID templates |

---

## 2. Final Public Sitemap, Role Matrix & Demo URLs

### A. Configurable Destinations (`config/bharatskillnova.php`)
- **Public Site (`BSN_PUBLIC_URL`):** `/` (Production: `https://bharatskillnova.com`)
- **Central ERP (`BSN_PORTAL_URL`):** `/login` (Production: `https://portal.bharatskillnova.com`)
- **Learning & Guest Portal (`BSN_LEARN_URL`):** `/mock-tests` (Production: `https://learn.bharatskillnova.com`)
- **Public Verification (`BSN_VERIFY_URL`):** `/check-certificate-marksheet` (Production: `https://verify.bharatskillnova.com`)

### B. Public Sitemap
- **Core & Info:** `/`, `/about-us`, `/mission`, `/corporate-members`, `/company`, `/chairman`, `/facilities`, `/news-announcements`, `/downloads`, `/gallery`, `/faqs`, `/help-centre`, `/contact-us`
- **Courses:** `/courses`, `/course/{slug}`
- **Franchise:** `/franchise-overview`, `/franchise-models`, `/franchise-eligibility`, `/franchise-onboarding`, `/franchise-faqs`, `/franchise`, `/franchise-status`, `/search_centre`
- **Auth & Admission:** `/student`, `/login`, `/admission-apply`, `/admission-enquiry`, `/admission-status`, `/password/reset`
- **Guest Study:** `/mock-tests`, `/mock-tests/{id}`, `/mock-tests/{id}/start`, `/mock-tests/attempts/{id}/result`
- **Verification & Exams:** `/check-certificate-marksheet`, `/check-student-id-card`, `/check-admission`, `/verify/cert/{cert_no}`, `/verify/certificate/{token}`, `/verify/marksheet/{token}`, `/verify/student/{token}`, `/exam-guidelines`, `/exam-schedule`
- **DPDP Legal:** `/privacy-policy`, `/terms-conditions`, `/refund-policy`, `/cookie-policy`, `/data-protection-policy`, `/disclaimer`, `/grievance-redressal`, `/data-deletion-request`

### C. Role / Module Matrix
| Role | Key | Login URL | Dashboard URL | Core Scope & Modules |
| :--- | :--- | :--- | :--- | :--- |
| Super Admin | `super_admin` (`admin`) | `/login` | `/admin/dashboard` | Franchise approvals, centres, courses, fees, finance, certificates, CMS, users, reports, audit logs |
| Franchise Owner | `franchise_owner` | `/login` | `/franchise-owner/dashboard` | Assigned centres, branch selector, wallet, staff, admission & fee performance |
| Academy Admin | `centre` | `/login` | `/centre/dashboard` | Enquiries, admissions, students, batches, faculty assignment, attendance, fees/receipts, exams |
| Faculty / Teacher | `staff` | `/login` | `/faculty/dashboard` | Assigned batches (`faculty_user_id`), attendance, materials/assignments, grading, marks entry |
| Student | `student` | `/student` | `/student/dashboard` | Profile, ID card, enrolled course/batch, study materials, fees/receipts, admit card, results, certificates, support |
| Exam Controller | `exam_controller` | `/login` | `/exam-controller/dashboard` | Exam scheduling, question bank, evaluation, result publishing, recheck resolution |
| Support / Verification | `support` | `/login` | `/support-desk/dashboard` | Ticket queue, assignment, replies, status updates, certificate verification |
| Guest Student | *(None)* | `/mock-tests` | `/mock-tests` | Free mock tests, daily quiz, autosave, timer, scorecard & rank (no login/OTP) |

---

## 3. Implemented Changes, Retired Extras & Preserved Historical Dependencies
- **Retired Extras:** All `/store/*`, `/admin/store/*`, `/mock-tests/*/checkout/*`, `/mock-tests/my-purchases`, and `/admin/mock-tests/orders` routes removed (`494` → `466` routes, returning `404`). Legacy `public/images/tech-era-*` and `public/css|js/drishti-*` deleted.
- **Preserved Historical Tables:** `digital_products` (`0` rows), `digital_orders` (`0` rows), `digital_order_items` (`0` rows), `mock_test_purchases` (`0` rows), `orders` (`0` rows) remain intact in schema (no destructive table drop). All core fee, wallet, receipt, admission, and certificate issuer fields remain fully functional.

---

## 4. Preview Index & Reproducible Automated Tests
- **Visual Comparison & QA Artifacts:**
  - Baseline Audit: `baseline_audit_screenshots.md`
  - Login & Registration Comparison: `login_register_comparison.md`
  - Public Pages Redesign (`1440×900` & `390×844`): `public_pages_redesign_report.md`
  - Final Multi-Viewport Responsive & 7-Role QA (`320px`, `390px`, `768px`, `1024px`, `1440px` via browser emulation): `responsive_qa_evidence.md`
- **Reproducible Test Command (disposable `bharatskill_test`):**
  ```powershell
  php artisan test tests/Feature/BharatSkillNovaTest.php tests/Feature/RolesAndFranchiseWorkflowTest.php tests/Feature/AcademyDailyOperationsTest.php tests/Feature/AcademyLmsBatchIsolationTest.php tests/Feature/IdentityAndMultiTeacherIsolationTest.php tests/Feature/FranchiseToAcademyDemoTest.php tests/Feature/MockTestExamCertificateDemoTest.php tests/Feature/OperationalModulesCompletenessTest.php tests/Feature/PublicMenuAndComplianceTest.php tests/Feature/CommercialRetirementTest.php tests/Feature/CrossPanelModuleAuditTest.php tests/Feature/FinalAcceptanceTest.php tests/Feature/NotificationDispatchServiceTest.php
  ```
  **Observed Result:** `27 passed (374 assertions), 0 failures` (`5.96s`).

---

## 5. Architecture, Database, Routes & Local Setup
- **Database:** `43` migrations in `database/migrations/` (latest: `2026_12_23_000003_add_faculty_user_id_to_batches_table.php`).
- **Policies:** `AdmissionPolicy`, `CentrePolicy`, `CertificatePolicy`, `FeePaymentPolicy`, `StudentPolicy`.
- **Services:** `FeeService`, `FileUploadService`, `MockTestQuestionImportService`, `NotificationDispatchService`, `PaymentGatewayService`, `QrCodeService`, `WalletService`.
- **Local Start (XAMPP):**
  1. Ensure MySQL is running (`bharatskill` for local app, `bharatskill_test` for PHPUnit).
  2. Run `php artisan optimize:clear` and `php artisan serve --host=127.0.0.1 --port=8099`.

---

## 6. Safe Demo Accounts & Admin Training Notes
- **Safe Demo Setup:** Never seed or reset `bharatskill` in production. Use `bharatskill_test` with `RolesAndPermissionsSeeder` or isolated QA seeds (`qa_super_admin@bharatskillnova.com`, `qa_franchise_owner@bharatskillnova.com`, `qa_centre@bharatskillnova.com`, `qa_staff@bharatskillnova.com`, `qa_exam_controller@bharatskillnova.com`, `qa_support@bharatskillnova.com`, student `BSN-QA-S1`).
- **Admin Training Notes:**
  - *Franchise Review:* Super Admin → `Franchise / Academies` → `Applications` → Request missing docs or Approve → Advance stages (`agreement_signed` → `fee_recorded` → `training_completed` → `activated`).
  - *Batch Faculty Assignment:* Academy Admin → `Batches` → Create/Edit Batch → assign Faculty user so only that teacher sees/manages the batch.
  - *Exam Publishing:* Exam Controller → `Examinations` → publish exam only after marks verification; unpublished exams remain blocked (`403`) on student marksheet views.

---

## 7. Staging, Backup/Restore & Production Dependencies
Full operational runbook is documented in `OPERATIONS_AND_DEPLOYMENT.md` (covering `.env` subdomain keys `BSN_*_URL`, `mysqldump` backup + isolated `bharatskill_test` restore verification, `queue:work`, `storage:link`, and live SMTP/SMS/WhatsApp/Razorpay credential requirements).

---

## 8. Commercial Proposal Line Items (Template for Owner Confirmation)
Per PRD §13 & PDF §9, separate commercial line items are structured below; all commercial figures and legal terms are marked **`[OWNER CONFIRMATION REQUIRED]`**:

| # | Line Item | Scope Covered | Amount / Quote | Timeline / Milestone |
| :- | :--- | :--- | :--- | :--- |
| 1 | UI/UX Design | Brand system (`#0B3D91`/`#FF8A00`/`#0F9D58`), Reference 1–5 layouts, mobile-first responsive components | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 2 | Public Website | Home, About, Courses, Franchise, Centre Locator, Verification, News, Downloads, DPDP pages | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 3 | Backend & Database | Laravel 12 schema (`43` migrations), RBAC, policies, academy/batch isolation, audit logs | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 4 | Academy ERP | Super Admin, Franchise Owner, Academy Admin, Support Desk, Finance/Receipts, Reports/CSV | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 5 | Student & Faculty Portals | Student self-service, LMS/assignments, Faculty batch-scoped attendance/grading, Guest Study | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 6 | Examination & Certificate Modules | Mock-test engine, formal exams, admit cards, marksheets, QR certificates, revocation | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 7 | Third-Party Integrations | Razorpay/Cashfree live gateway, SMTP Email, SMS & WhatsApp API providers | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 8 | Hosting, Deployment & Backups | Production server/subdomains, SSL, cron backups, isolated restore & monitoring | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |
| 9 | Maintenance & Support | Post-launch bug fixes, security updates, SLA support | `[OWNER CONFIRMATION REQUIRED]` | `[OWNER CONFIRMATION REQUIRED]` |

- **Exclusions, Payment Schedule, Source-Code Ownership, Warranty Period & Recurring Costs:** `[OWNER CONFIRMATION REQUIRED]`


---

## 9. Final Start-to-End Audit & Regression Run (2026-12-23)

- **PHPUnit Baseline (`bharatskill_test`, before test-DB seed & fixture alignment):** `223 failed, 1 risky, 137 passed` (primarily caused by unseeded `bharatskill_test`, hardcoded `district_id => 1` / `State::create` duplicate keys, retired `admin.downloads.orders*` routes, disabled Razorpay online payment in Cash-Only/Coin mode, and legacy `TECH ERA COMPUTER` / `Dossier` test assertions).
- **PHPUnit Final Regression (`bharatskill_test`, after fixes):** **`357 passed (2230 assertions), 0 failed, 0 risky`** (`php artisan test`).
- **Additional Fixes Verified in This Pass:**
  1. **Factories & Test Fixtures:** Updated `CentreFactory`, `CourseFactory`, `StudentFactory`, `AdmissionApplicationFactory`, and 10+ Feature test files (`State::firstOrCreate`) so tests run cleanly and repeatably on `bharatskill_test`.
  2. **Course Category Partial Filter (`CoursePublicController@index`):** Updated partial category lookup to match all matching categories via `whereIn('category_id', $matchedCategoryIds)` instead of only `first()`.
  3. **Report Exports (`AdminReportController` + `admin/reports/print.blade.php`):** Added `?format=excel` (`.xls`) and `?format=pdf` (printable A4 report view) alongside default CSV on student report exports.
  4. **Theme Toggle & Dark Mode Contrast (`admin.blade.php`, `centre.blade.php`, `student.blade.php`, `bsn-admin.css`):** Synced `#centreModeToggle` / `#studentModeToggle` / `#bsnModeToggle` (`bsn_admin_mode`) and fixed dark-mode contrast on `.table-custom`, `.card-header`, `.btn-outline-dark`, `.btn-outline-secondary`, `.btn-warning`, and subtle status badges.
  5. **Centre Module & Coin/Cash Mode:** Verified all 14+ core `/centre/*` routes (`200 OK`), updated `centre/dashboard.blade.php` and `centre/wallet/index.blade.php` to Coins + Cash mode, and verified `CoinAndCashSystemTest`, `CentrePortalModuleTest`, and `AcademyDailyOperationsTest`.
