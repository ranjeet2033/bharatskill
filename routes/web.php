<?php

use App\Http\Controllers\Admin\AdminAdmissionController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminBatchController;
use App\Http\Controllers\Admin\AdminCertificateController;
use App\Http\Controllers\FranchiseLandingController;
use App\Http\Controllers\Centre\CentreLandingPageController;
use App\Http\Controllers\Admin\AdminCentreController;
use App\Http\Controllers\Admin\AdminCmsController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminCourseSubjectController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDownloadController;
use App\Http\Controllers\Admin\AdminExamController;
use App\Http\Controllers\Admin\AdminExpenseController;
use App\Http\Controllers\Admin\AdminFeeController;
use App\Http\Controllers\Admin\AdminMaterialController;
use App\Http\Controllers\Admin\AdminMockTestController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminIdCardDesignController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminSupportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Centre\CentreBatchController;
use App\Http\Controllers\Centre\CentreDashboardController;
use App\Http\Controllers\Centre\CentreDownloadController;
use App\Http\Controllers\Centre\CentreEnquiryController;
use App\Http\Controllers\Centre\CentreExamController;
use App\Http\Controllers\Centre\CentreFeeController;
use App\Http\Controllers\Centre\CentreProfileController;
use App\Http\Controllers\Centre\CentreStudentController;
use App\Http\Controllers\Centre\CentreSupportController;
use App\Http\Controllers\Centre\CentreWalletController;
use App\Http\Controllers\CoursePublicController;
use App\Http\Controllers\EnquiryPublicController;
use App\Http\Controllers\FranchisePublicController;
use App\Http\Controllers\GeoController;
use App\Http\Controllers\PaymentPublicController;
use App\Http\Controllers\PublicMockTestController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Student\StudentAcademicController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentFeeController;
use App\Http\Controllers\Student\StudentMockTestController;
use App\Http\Controllers\Student\StudentNotificationController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Student\StudentSupportController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - BHARAT SKILLNOVA
|--------------------------------------------------------------------------
| Public website, courses, verification engine, franchise portal,
| payments, and multi-guard authentication.
|
*/

// 0. Production Subdomain Entry Points (MUST be registered before '/' fallback route)
if (config('bharatskillnova.student_host')) {
    Route::domain(config('bharatskillnova.student_host'))->group(function () {
        Route::get('/', [StudentAuthController::class, 'showLoginForm']);

        // Never open Study Portal / Mock Tests on the Student Login subdomain when a separate Study host exists
        if (config('bharatskillnova.study_host') && config('bharatskillnova.study_host') !== config('bharatskillnova.student_host')) {
            $redirectStudyFromStudentHost = function (\Illuminate\Http\Request $request, ?string $any = null) {
                $studyBase = rtrim((string) config('bharatskillnova.destinations.study'), '/');
                if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isStudent()) {
                    $path = trim($request->path(), '/');
                    if (preg_match('#^mock-tests/(\d+)#', $path, $m)) {
                        $request->merge(['test_id' => $m[1]]);
                        return app(StudentDashboardController::class)->redirectToStudyPortal($request, 'mock-test');
                    }
                    if (str_contains($path, 'pdf-library')) {
                        return app(StudentDashboardController::class)->redirectToStudyPortal($request, 'pdf-library');
                    }
                    return app(StudentDashboardController::class)->redirectToStudyPortal($request, 'mock-tests');
                }
                $targetPath = ltrim($request->getRequestUri(), '/');
                return redirect()->away($studyBase . ($targetPath !== '' ? '/' . $targetPath : ''), 302);
            };
            Route::get('/study', $redirectStudyFromStudentHost);
            Route::get('/study/{any}', $redirectStudyFromStudentHost)->where('any', '.*');
            Route::get('/mock-tests', $redirectStudyFromStudentHost);
            Route::get('/mock-tests/{any}', $redirectStudyFromStudentHost)->where('any', '.*');
        }
    });
}
if (config('bharatskillnova.mocktest_host') && config('bharatskillnova.mocktest_host') !== config('bharatskillnova.study_host')) {
    Route::domain(config('bharatskillnova.mocktest_host'))->group(function () {
        Route::any('/{any?}', [PublicMockTestController::class, 'redirectToStudy'])
            ->where('any', '.*');
    });
}
if (config('bharatskillnova.study_host')) {
    Route::domain(config('bharatskillnova.study_host'))->group(function () {
        Route::get('/', [PublicMockTestController::class, 'index']);
        Route::get('/login', [StudentAuthController::class, 'showMockTestLoginForm']);
        Route::get('/sso', [StudentAuthController::class, 'ssoLogin']);
        Route::get('/study/sso', [StudentAuthController::class, 'ssoLogin']);
        Route::get('/pdf-library', [\App\Http\Controllers\StudyPdfLibraryController::class, 'index']);
        Route::post('/pdf-library/{studyPdf}/unlock', [\App\Http\Controllers\StudyPdfLibraryController::class, 'unlock']);
        Route::get('/pdf-library/{studyPdf}/view', [\App\Http\Controllers\StudyPdfLibraryController::class, 'view']);
        Route::get('/pdf-library/{studyPdf}/stream', [\App\Http\Controllers\StudyPdfLibraryController::class, 'stream']);
        Route::post('/pdf-library/{studyPdf}/checkout/initiate', [\App\Http\Controllers\StudyPdfLibraryController::class, 'checkoutInitiate']);
        Route::post('/pdf-library/{studyPdf}/checkout/verify', [\App\Http\Controllers\StudyPdfLibraryController::class, 'checkoutVerify']);
        Route::get('/mock-tests', [PublicMockTestController::class, 'index']);
        Route::get('/mock-tests/{mock_test}', [PublicMockTestController::class, 'show']);
        Route::post('/mock-tests/{mock_test}/guest-start', [PublicMockTestController::class, 'guestStart']);
        Route::get('/mock-tests/{mock_test}/start', [PublicMockTestController::class, 'start']);
        Route::post('/mock-tests/{mock_test}/autosave', [PublicMockTestController::class, 'autosave']);
        Route::post('/mock-tests/{mock_test}/submit', [PublicMockTestController::class, 'submit']);
        Route::get('/mock-tests/attempts/{attempt}/result', [PublicMockTestController::class, 'result']);
        Route::get('/notes/{material}/view', [PublicMockTestController::class, 'downloadFreeNote']);
        Route::get('/notes/{material}/download', [PublicMockTestController::class, 'downloadFreeNote']);
        Route::get('/notes/{material}/stream', [PublicMockTestController::class, 'streamFreeNote']);
    });
}
if (config('bharatskillnova.portal_host')) {
    Route::domain(config('bharatskillnova.portal_host'))->group(function () {
        Route::get('/', [LoginController::class, 'showLoginForm']);
    });
}
if (config('bharatskillnova.verify_host')) {
    Route::domain(config('bharatskillnova.verify_host'))->group(function () {
        Route::get('/', [VerificationController::class, 'certificateIndex']);
    });
}

// 1. Core Public Informational Pages
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about-us', [PublicController::class, 'about'])->name('about');
Route::get('/company', [PublicController::class, 'company'])->name('company');
Route::get('/chairman', [PublicController::class, 'chairman'])->name('chairman');
Route::get('/mission', [PublicController::class, 'mission'])->name('mission');
Route::get('/corporate-members', [PublicController::class, 'members'])->name('members');
Route::get('/facilities', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/contact-us', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact-us', [PublicController::class, 'submitContact'])->name('contact.submit');
Route::get('/privacy-policy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms-conditions', [PublicController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [PublicController::class, 'refund'])->name('refund');
Route::get('/cookie-policy', [PublicController::class, 'cookiePolicy'])->name('policy.cookie');
Route::get('/data-protection-policy', [PublicController::class, 'dataProtection'])->name('policy.data-protection');
Route::get('/disclaimer', [PublicController::class, 'disclaimer'])->name('policy.disclaimer');
Route::get('/grievance-redressal', [PublicController::class, 'grievance'])->name('policy.grievance');
Route::post('/grievance-redressal', [PublicController::class, 'submitDpdpRequest'])->middleware('throttle:10,1')->name('policy.grievance.submit');
Route::get('/data-deletion-request', [PublicController::class, 'dataDeletion'])->name('policy.data-deletion');
Route::post('/data-deletion-request', [PublicController::class, 'submitDpdpRequest'])->middleware('throttle:10,1')->name('policy.data-deletion.submit');
Route::get('/faqs', [PublicController::class, 'faqs'])->name('faqs');
Route::get('/news-announcements', [PublicController::class, 'news'])->name('news');
Route::get('/franchise-overview', [PublicController::class, 'franchiseOverview'])->name('franchise.overview');
Route::get('/franchise-models', [PublicController::class, 'franchiseModels'])->name('franchise.models');
Route::get('/franchise-eligibility', [PublicController::class, 'franchiseEligibility'])->name('franchise.eligibility');
Route::get('/franchise-onboarding', [PublicController::class, 'franchiseOnboarding'])->name('franchise.onboarding');
Route::get('/franchise-faqs', [PublicController::class, 'franchiseFaqs'])->name('franchise.faqs');
Route::get('/exam-guidelines', [PublicController::class, 'examGuidelines'])->name('exam.guidelines');
Route::get('/exam-schedule', [PublicController::class, 'examSchedule'])->name('exam.schedule');
Route::get('/downloads', [PublicController::class, 'downloads'])->name('downloads.public');
Route::get('/help-centre', [PublicController::class, 'helpCentre'])->name('help.centre');

// 2. Enquiries, Admissions & Public Forms (Rate limited)
Route::middleware('throttle:15,1')->group(function () {
    Route::post('/demo-request', [EnquiryPublicController::class, 'storeDemo'])->name('demo.request');
    Route::post('/contact-us', [PublicController::class, 'submitContact'])->name('contact.submit');
    Route::post('/admission-enquiry', [EnquiryPublicController::class, 'storeAdmissionEnquiry'])->name('enquiry.admission.submit');
    Route::post('/admission-apply', [EnquiryPublicController::class, 'storeAdmissionApplication'])->name('admission.apply.submit');
    Route::post('/admission-status', [EnquiryPublicController::class, 'checkAdmissionStatus'])->name('admission.status.submit');
    Route::post('/frenchise/submit', [FranchisePublicController::class, 'store'])->name('franchise.apply.submit');
    Route::post('/franchise/submit', [FranchisePublicController::class, 'store']);
    Route::post('/frenchise-status', [FranchisePublicController::class, 'checkStatus'])->name('franchise.status.submit');
    Route::post('/franchise-status', [FranchisePublicController::class, 'checkStatus']);
});

Route::get('/admission-enquiry', [EnquiryPublicController::class, 'admissionEnquiryIndex'])->name('enquiry.admission');
Route::get('/admission-apply', [EnquiryPublicController::class, 'admissionApplyIndex'])->name('admission.apply');
Route::get('/admission-status', [EnquiryPublicController::class, 'admissionStatusIndex'])->name('admission.status');
Route::get('/admission/acknowledgement/{application_no}', [EnquiryPublicController::class, 'printAcknowledgement'])
    ->name('admission.acknowledgement')
    ->where('application_no', '.*');

// 3. Courses Directory & Slug Details
Route::get('/courses', [CoursePublicController::class, 'index'])->name('courses.index');
Route::get('/course/{slug}', [CoursePublicController::class, 'show'])->name('courses.show');

// Legacy blog routes retired (News & Announcements used per customer sitemap)

// 4. Verification Engine (Certificates, Marksheets, QR scan, and Admissions - Rate limited)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/check-certificate-marksheet', [VerificationController::class, 'certificateIndex'])->name('verify.certificate');
    Route::post('/check-certificate-marksheet', [VerificationController::class, 'verifyCertificate'])->name('verify.certificate.submit');
    Route::get('/verify/cert/{cert_no}', [VerificationController::class, 'directVerifyCert'])->where('cert_no', '.*')->name('verify.cert.direct');
    Route::get('/verify/certificate/{token}', [VerificationController::class, 'directVerifyCert'])->where('token', '.*')->name('verify.certificate.token');
    Route::get('/verify/marksheet/{token}', [VerificationController::class, 'directVerifyMarksheet'])->where('token', '.*')->name('verify.marksheet.token');
    Route::get('/check-admission', [VerificationController::class, 'admissionIndex'])->name('verify.admission');
    Route::post('/check-admission', [VerificationController::class, 'verifyAdmission'])->name('verify.admission.submit');
    Route::get('/check-student-id-card', [VerificationController::class, 'studentIdCardIndex'])->name('verify.student.search');
    Route::post('/check-student-id-card', [VerificationController::class, 'verifyStudentIdCard'])->name('verify.student.search.submit');
    Route::get('/verify/student/{token}', [VerificationController::class, 'verifyStudentCard'])->name('verify.student');
});

// 5. Online Fee Payment Workflow & Gateway Verification
Route::get('/online-payment', [PaymentPublicController::class, 'index'])->name('payment.index');
Route::post('/online-payment/initiate', [PaymentPublicController::class, 'initiateOrder'])->middleware('throttle:15,1')->name('payment.initiate');
Route::post('/online-payment/process', [PaymentPublicController::class, 'process'])->middleware('throttle:15,1')->name('payment.process');
Route::post('/online-payment/verify', [PaymentPublicController::class, 'verifyPayment'])->middleware('throttle:15,1')->name('payment.verify');
Route::post('/api/payment/webhook', [PaymentPublicController::class, 'webhook'])->name('payment.webhook');
Route::get('/online-payment/receipt/{transaction_id}', [PaymentPublicController::class, 'receipt'])->name('payment.receipt');

// 6. Franchise Public Zone
Route::get('/franchise', [FranchisePublicController::class, 'create'])->name('franchise.apply');
Route::get('/frenchise', [FranchisePublicController::class, 'create']);

Route::get('/search_centre', [FranchisePublicController::class, 'searchIndex'])->name('franchise.search');
Route::get('/search-centre', [FranchisePublicController::class, 'searchIndex']);

Route::get('/franchise-status', [FranchisePublicController::class, 'statusIndex'])->name('franchise.status');
Route::get('/frenchise-status', [FranchisePublicController::class, 'statusIndex']);
Route::post('/franchise-status/{applicationNo}/upload-missing', [FranchisePublicController::class, 'uploadMissingDocuments'])->name('franchise.upload-missing');

// 6.1 Digital Store retired (unrequested commercial module)

// 6.2 Public Mock Tests & Guest Study Portal (Zero login required for free tests)
Route::get('/study', [PublicMockTestController::class, 'index'])->name('study.index');
Route::get('/mock-tests', [PublicMockTestController::class, 'index'])->name('mock-tests.index');
Route::get('/mock-tests/{mock_test}', [PublicMockTestController::class, 'show'])->name('mock-tests.show');
Route::post('/mock-tests/{mock_test}/guest-start', [PublicMockTestController::class, 'guestStart'])->name('mock-tests.guest-start');
Route::get('/mock-tests/{mock_test}/start', [PublicMockTestController::class, 'start'])->name('mock-tests.start');
Route::post('/mock-tests/{mock_test}/autosave', [PublicMockTestController::class, 'autosave'])->name('mock-tests.autosave');
Route::post('/mock-tests/{mock_test}/submit', [PublicMockTestController::class, 'submit'])->name('mock-tests.submit');
Route::get('/mock-tests/attempts/{attempt}/result', [PublicMockTestController::class, 'result'])->name('mock-tests.result');

// Common Portal Spelling & Root Redirects
Route::get('/centre', fn() => redirect()->route('centre.dashboard'));
Route::get('/center', fn() => redirect()->route('centre.dashboard'));
Route::get('/center/dashboard', fn() => redirect()->route('centre.dashboard'));
Route::get('/admin', fn() => redirect()->route('admin.dashboard'));

// 6.2 Dedicated Franchise Landing Pages
Route::get('/c/{code}', [FranchiseLandingController::class, 'showByCode'])->name('franchise.landing.code');
Route::get('/branch/{slug}', [FranchiseLandingController::class, 'showBySlug'])->name('franchise.landing.slug');
Route::get('/study-centre/{slug}', [FranchiseLandingController::class, 'showBySlug']);
Route::get('/franchise-branch/{slug}', [FranchiseLandingController::class, 'showBySlug']);
Route::post('/c/{code}/enquiry', [FranchiseLandingController::class, 'submitEnquiry'])->name('franchise.landing.enquiry');

// 7. Authentication & Rate-limited Access Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/student', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
Route::get('/student/login', [StudentAuthController::class, 'showLoginForm']);
Route::post('/student/login', [StudentAuthController::class, 'login'])->middleware('throttle:6,1')->name('student.login.submit');

// Separate Study Login + Seamless SSO + Guest Entry + Free Notes Download
Route::get('/study/login', [StudentAuthController::class, 'showMockTestLoginForm'])->name('study.login');
Route::get('/study/sso', [StudentAuthController::class, 'ssoLogin'])->name('study.sso');
Route::get('/mocktest/login', [StudentAuthController::class, 'showMockTestLoginForm'])->name('mocktest.login');
Route::post('/mocktest/login', [StudentAuthController::class, 'mockTestLogin'])->middleware('throttle:6,1')->name('mocktest.login.submit');
Route::post('/study/guest-enter', [PublicMockTestController::class, 'guestEnter'])->name('study.guest-enter');
Route::get('/study/notes/{material}/download', [PublicMockTestController::class, 'downloadFreeNote'])->name('study.notes.download');
Route::get('/study/notes/{material}/stream', [PublicMockTestController::class, 'streamFreeNote'])->name('study.notes.stream');

// Study Notes / PDF Library (Google Drive & Uploaded PDF Viewer with Guest / Fee + DOB Lock)
Route::get('/study/pdf-library', [\App\Http\Controllers\StudyPdfLibraryController::class, 'index'])->name('study.pdf-library.index');
Route::post('/study/pdf-library/{studyPdf}/unlock', [\App\Http\Controllers\StudyPdfLibraryController::class, 'unlock'])->name('study.pdf-library.unlock');
Route::get('/study/pdf-library/{studyPdf}/view', [\App\Http\Controllers\StudyPdfLibraryController::class, 'view'])->name('study.pdf-library.view');
Route::get('/study/pdf-library/{studyPdf}/stream', [\App\Http\Controllers\StudyPdfLibraryController::class, 'stream'])->name('study.pdf-library.stream');
Route::post('/study/pdf-library/{studyPdf}/checkout/initiate', [\App\Http\Controllers\StudyPdfLibraryController::class, 'checkoutInitiate'])->name('study.pdf-library.checkout.initiate');
Route::post('/study/pdf-library/{studyPdf}/checkout/verify', [\App\Http\Controllers\StudyPdfLibraryController::class, 'checkoutVerify'])->name('study.pdf-library.checkout.verify');

// Password Reset Routes (Rate limited)
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:6,1')->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');

// 8. Protected Portals (Strict Role-Gated)
Route::middleware(['role:super_admin,franchise_owner'])->prefix('franchise-owner')->name('franchise-owner.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PanelDashboardController::class, 'franchiseOwner'])->name('dashboard');
    Route::get('/branches', [\App\Http\Controllers\PanelDashboardController::class, 'franchiseBranches'])->name('branches');
    Route::get('/students', [\App\Http\Controllers\PanelDashboardController::class, 'franchiseStudents'])->name('students');
    Route::get('/fees', [\App\Http\Controllers\PanelDashboardController::class, 'franchiseFees'])->name('fees');
    Route::get('/wallet', [\App\Http\Controllers\PanelDashboardController::class, 'franchiseWallet'])->name('wallet');
});

Route::middleware(['role:super_admin,staff', 'centre.active'])->prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PanelDashboardController::class, 'faculty'])->name('dashboard');
    Route::get('/batches', [\App\Http\Controllers\PanelDashboardController::class, 'facultyBatches'])->name('batches');
    Route::get('/attendance', [\App\Http\Controllers\PanelDashboardController::class, 'facultyAttendance'])->name('attendance');
    Route::post('/attendance/{batch}', [\App\Http\Controllers\PanelDashboardController::class, 'facultyMarkAttendance'])->name('attendance.mark');
    Route::get('/marks', [\App\Http\Controllers\PanelDashboardController::class, 'facultyMarks'])->name('marks');
    Route::post('/marks/{exam}', [\App\Http\Controllers\PanelDashboardController::class, 'facultyStoreMarks'])->name('marks.store');
    Route::post('/materials', [\App\Http\Controllers\PanelDashboardController::class, 'storeFacultyMaterial'])->name('materials.store');
    Route::get('/study-pdfs', [\App\Http\Controllers\FacultyStudyPdfController::class, 'index'])->name('study-pdfs.index');
    Route::post('/study-pdfs', [\App\Http\Controllers\FacultyStudyPdfController::class, 'store'])->name('study-pdfs.store');
    Route::post('/assignments/{submission}/grade', [\App\Http\Controllers\PanelDashboardController::class, 'gradeSubmission'])->name('assignments.grade');
});

Route::middleware(['role:super_admin,admin,exam_controller'])->prefix('exam-controller')->name('exam-controller.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PanelDashboardController::class, 'examController'])->name('dashboard');
    Route::post('/exams/{exam}/publish', [\App\Http\Controllers\PanelDashboardController::class, 'publishExam'])->name('exams.publish');
    Route::post('/recheck/{result}', [\App\Http\Controllers\PanelDashboardController::class, 'resolveRecheck'])->name('recheck.resolve');
});

Route::middleware(['role:super_admin,admin,support'])->prefix('support-desk')->name('support-desk.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PanelDashboardController::class, 'supportDesk'])->name('dashboard');
});

// Examination Controller & Admin Shared Exam Routes
Route::middleware(['role:super_admin,admin,exam_controller'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/exams/questions', [AdminExamController::class, 'questions'])->name('exams.questions');
    Route::get('/exams/questions/create', [AdminExamController::class, 'createQuestion'])->name('exams.questions.create');
    Route::post('/exams/questions', [AdminExamController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::get('/exams/questions/{question}/edit', [AdminExamController::class, 'editQuestion'])->name('exams.questions.edit');
    Route::put('/exams/questions/{question}', [AdminExamController::class, 'updateQuestion'])->name('exams.questions.update');
    Route::delete('/exams/questions/{question}', [AdminExamController::class, 'destroyQuestion'])->name('exams.questions.destroy');

    Route::get('/exams/results', [AdminExamController::class, 'results'])->name('exams.results');
    Route::get('/exams/results/create', [AdminExamController::class, 'createResult'])->name('exams.results.create');
    Route::post('/exams/results', [AdminExamController::class, 'storeResult'])->name('exams.results.store');
    Route::get('/exams/results/{result}', [AdminExamController::class, 'showResult'])->name('exams.results.show');
    Route::post('/exams/results/{result}/status', [AdminExamController::class, 'updateResultStatus'])->name('exams.results.status');

    Route::get('/exams/course-subjects/{course}', [AdminExamController::class, 'getCourseSubjects'])->name('exams.course.subjects');
    Route::resource('exams', AdminExamController::class);

    // Allow Exam Controller to view student profile & print documents (ID Card, Admission Form, Certificate, Marksheet)
    Route::get('/students/{student}', [AdminStudentController::class, 'show'])->whereNumber('student')->name('students.show');
    Route::get('/students/{student}/id-card', [AdminStudentController::class, 'idCard'])->whereNumber('student')->name('students.id-card');
    Route::get('/admissions/{admission}/print', [AdminAdmissionController::class, 'printAdmissionForm'])->whereNumber('admission')->name('admissions.print');
    Route::get('/certificates/{certificate}/print', [AdminCertificateController::class, 'print'])->whereNumber('certificate')->name('certificates.print');
    Route::get('/marksheets/{marksheet}/print', [AdminCertificateController::class, 'printMarksheet'])->whereNumber('marksheet')->name('marksheets.print');
});

// Support & Admin Shared Support Routes
Route::middleware(['role:super_admin,admin,support'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/support/{ticket}/reply', [AdminSupportController::class, 'reply'])->name('support.reply');
    Route::post('/support/{ticket}/assign', [AdminSupportController::class, 'assign'])->name('support.assign');
    Route::post('/support/{ticket}/status', [AdminSupportController::class, 'updateStatus'])->name('support.status');
    Route::resource('support', AdminSupportController::class)->parameters(['support' => 'ticket'])->except(['edit', 'update']);
});

Route::middleware(['role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Live Server Storage Link Fix (Safe for shared hosting / exec-disabled servers)
    Route::get('/fix-storage-link', function () {
        try {
            $target = storage_path('app/public');
            $link = public_path('storage');
            $messages = [];

            // 1. If public/storage does not exist, try symlink without exec
            if (!file_exists($link)) {
                $linked = false;
                if (function_exists('symlink') && !windows_os()) {
                    try {
                        $linked = @symlink($target, $link);
                    } catch (\Throwable $e) {}
                }

                if (!$linked) {
                    \Illuminate\Support\Facades\File::makeDirectory($link, 0755, true, true);
                    $messages[] = 'Created public/storage directory.';
                } else {
                    $messages[] = 'Connected public/storage symlink.';
                }
            }

            // 2. Synchronize all files from storage/app/public to public/storage
            if (\Illuminate\Support\Facades\File::isDirectory($target)) {
                \Illuminate\Support\Facades\File::copyDirectory($target, $link);
                $messages[] = 'Synchronized files to public/storage.';
            }

            // 3. Mirror uploads to public/uploads
            $targetUploads = storage_path('app/public/uploads');
            $publicUploads = public_path('uploads');
            if (\Illuminate\Support\Facades\File::isDirectory($targetUploads)) {
                if (!\Illuminate\Support\Facades\File::isDirectory($publicUploads)) {
                    \Illuminate\Support\Facades\File::makeDirectory($publicUploads, 0755, true, true);
                }
                \Illuminate\Support\Facades\File::copyDirectory($targetUploads, $publicUploads);
                $messages[] = 'Mirrored files to public/uploads.';
            }

            return back()->with('success', 'Storage link configured successfully! ' . implode(' ', $messages));
        } catch (\Throwable $e) {
            return back()->with('error', 'Storage sync error: ' . $e->getMessage());
        }
    })->name('fix-storage-link');

    // Module 2: Students
    Route::get('/students/export', [AdminStudentController::class, 'export'])->name('students.export');
    Route::post('/students/{student}/add-course', [AdminStudentController::class, 'addCourse'])->name('students.add-course');
    Route::post('/students/{student}/admissions/{admission}/date', [AdminStudentController::class, 'updateAdmissionDate'])->name('students.admissions.date');
    Route::resource('students', AdminStudentController::class)->except(['show']);

    // Module 3: Admissions & Applications
    Route::get('/admissions', [AdminAdmissionController::class, 'index'])->name('admissions.index');
    Route::post('/admissions/toggle-self-registration', [AdminAdmissionController::class, 'toggleSelfRegistration'])->name('admissions.toggle-self-registration');
    Route::get('/admissions/create', [AdminAdmissionController::class, 'create'])->name('admissions.create');
    Route::post('/admissions', [AdminAdmissionController::class, 'store'])->name('admissions.store');
    Route::get('/admissions/applications/{application}', [AdminAdmissionController::class, 'showApplication'])->name('admissions.application.show');
    Route::post('/admissions/applications/{application}/approve', [AdminAdmissionController::class, 'approveApplication'])->name('admissions.application.approve');
    Route::post('/admissions/applications/{application}/reject', [AdminAdmissionController::class, 'rejectApplication'])->name('admissions.application.reject');
    Route::get('/admissions/{admission}/edit', [AdminAdmissionController::class, 'edit'])->name('admissions.edit');
    Route::put('/admissions/{admission}', [AdminAdmissionController::class, 'update'])->name('admissions.update');
    // Admissions Print (moved to shared read-only group with Exam Controller)
    Route::delete('/admissions/{admission}', [AdminAdmissionController::class, 'destroy'])->name('admissions.destroy');

    // Module 4: Courses & Curriculum
    Route::post('/courses/{course}/subjects', [AdminCourseSubjectController::class, 'store'])->name('courses.subjects.store');
    Route::put('/courses/{course}/subjects/{subject}', [AdminCourseSubjectController::class, 'update'])->name('courses.subjects.update');
    Route::delete('/courses/{course}/subjects/{subject}', [AdminCourseSubjectController::class, 'destroy'])->name('courses.subjects.destroy');
    Route::resource('courses', AdminCourseController::class);

    // Module 5: Batches & Attendance
    Route::get('/batches/attendance/report', [AdminBatchController::class, 'attendanceReport'])->name('batches.attendance.report');
    Route::get('/batches/{batch}/attendance', [AdminBatchController::class, 'attendanceSheet'])->name('batches.attendance.sheet');
    Route::post('/batches/{batch}/attendance', [AdminBatchController::class, 'markAttendance'])->name('batches.attendance.mark');
    Route::post('/batches/{batch}/enroll', [AdminBatchController::class, 'enrollStudents'])->name('batches.enroll');
    Route::post('/batches/{batch}/unenroll/{student}', [AdminBatchController::class, 'unenrollStudent'])->name('batches.unenroll');
    Route::resource('batches', AdminBatchController::class);

    // Module 6B: Online Mock Tests
    Route::get('/mock-tests/questions/sample-csv', [AdminMockTestController::class, 'downloadSampleCsv'])->name('mock-tests.questions.sample-csv');
    Route::get('/mock-tests/{mock_test}/chapters', [AdminMockTestController::class, 'chapters'])->name('mock-tests.chapters');
    Route::post('/mock-tests/{mock_test}/chapters', [AdminMockTestController::class, 'storeChapter'])->name('mock-tests.chapters.store');
    Route::put('/mock-tests/{mock_test}/chapters/{chapter}', [AdminMockTestController::class, 'updateChapter'])->name('mock-tests.chapters.update');
    Route::delete('/mock-tests/{mock_test}/chapters/{chapter}', [AdminMockTestController::class, 'destroyChapter'])->name('mock-tests.chapters.destroy');
    Route::get('/mock-tests/{mock_test}/questions', [AdminMockTestController::class, 'questions'])->name('mock-tests.questions');
    Route::post('/mock-tests/{mock_test}/questions', [AdminMockTestController::class, 'storeQuestion'])->name('mock-tests.questions.store');
    Route::post('/mock-tests/{mock_test}/questions/bulk-preview', [AdminMockTestController::class, 'previewBulkQuestions'])->name('mock-tests.questions.bulk-preview');
    Route::post('/mock-tests/{mock_test}/questions/bulk-import', [AdminMockTestController::class, 'bulkImportQuestions'])->name('mock-tests.questions.bulk-import');
    Route::put('/mock-tests/{mock_test}/questions/{question}', [AdminMockTestController::class, 'updateQuestion'])->name('mock-tests.questions.update');
    Route::delete('/mock-tests/{mock_test}/questions/{question}', [AdminMockTestController::class, 'destroyQuestion'])->name('mock-tests.questions.destroy');
    Route::get('/mock-tests/{mock_test}/attempts', [AdminMockTestController::class, 'attempts'])->name('mock-tests.attempts');
    Route::resource('mock-tests', AdminMockTestController::class)->except(['show']);

    // Module 7: Study Materials
    Route::post('/materials/{material}/toggle-status', [AdminMaterialController::class, 'toggleStatus'])->name('materials.toggle-status');
    Route::resource('materials', AdminMaterialController::class);

    // Module 8: Certificates & Marksheets
    // Certificates & Marksheets Print (moved to shared read-only group with Exam Controller)
    Route::get('/certificates/{certificate}/marksheet', [AdminCertificateController::class, 'marksheet'])->name('certificates.marksheet');
    // Marksheet Print (moved to shared read-only group with Exam Controller)
    Route::post('/certificates/{certificate}/revoke', [AdminCertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::post('/certificates/{certificate}/reissue', [AdminCertificateController::class, 'reissue'])->name('certificates.reissue');
    Route::resource('certificates', AdminCertificateController::class)->except(['edit', 'update', 'destroy']);

    // Module 9: Fees & Payments
    Route::get('/fees/dues', [AdminFeeController::class, 'dues'])->name('fees.dues');
    Route::get('/fees/receipts/{receipt}', [AdminFeeController::class, 'receipt'])->name('fees.receipt');
    Route::post('/fees/payments/{payment}/refund', [AdminFeeController::class, 'refund'])->name('fees.refund');
    Route::get('/fees/structures', [AdminFeeController::class, 'structures'])->name('fees.structures');
    Route::get('/fees/structures/create', [AdminFeeController::class, 'createStructure'])->name('fees.structures.create');
    Route::post('/fees/structures', [AdminFeeController::class, 'storeStructure'])->name('fees.structures.store');
    Route::get('/fees/structures/{structure}/edit', [AdminFeeController::class, 'editStructure'])->name('fees.structures.edit');
    Route::put('/fees/structures/{structure}', [AdminFeeController::class, 'updateStructure'])->name('fees.structures.update');
    Route::delete('/fees/structures/{structure}', [AdminFeeController::class, 'destroyStructure'])->name('fees.structures.destroy');
    Route::get('/fees/admissions/{admission}/schedule', [AdminFeeController::class, 'assignScheduleForm'])->name('fees.schedule');
    Route::post('/fees/admissions/{admission}/schedule', [AdminFeeController::class, 'storeScheduleAssignment'])->name('fees.schedule.store');
    Route::resource('fees', AdminFeeController::class)->only(['index', 'create', 'store']);

    // Module 10: Franchise & Centres
    Route::get('/centres/applications', [AdminCentreController::class, 'applications'])->name('centres.applications');
    Route::get('/centres/applications/{application}', [AdminCentreController::class, 'showApplication'])->name('centres.applications.show');
    Route::post('/centres/applications/{application}/approve', [AdminCentreController::class, 'approveApplication'])->name('centres.applications.approve');
    Route::post('/centres/applications/{application}/reject', [AdminCentreController::class, 'rejectApplication'])->name('centres.applications.reject');
    Route::post('/centres/applications/{application}/missing-documents', [AdminCentreController::class, 'requestMissingDocuments'])->name('centres.applications.missing-documents');
    Route::post('/centres/applications/{application}/advance-stage', [AdminCentreController::class, 'advanceWorkflowStage'])->name('centres.applications.advance-stage');
    Route::get('/centres/{centre}/certificate', [AdminCentreController::class, 'certificate'])->name('centres.certificate');
    Route::get('/centres/{centre}/id-card', [AdminCentreController::class, 'idCard'])->name('centres.id-card');
    Route::post('/centres/{centre}/toggle-status', [AdminCentreController::class, 'toggleStatus'])->name('centres.toggle-status');
    Route::resource('centres', AdminCentreController::class);

    // Module 11: Downloads & Resources
    Route::post('/downloads/{download}/toggle-status', [AdminDownloadController::class, 'toggleStatus'])->name('downloads.toggle-status');
    Route::get('/downloads/{download}/download', [AdminDownloadController::class, 'downloadFile'])->name('downloads.download-file');
    Route::resource('downloads', AdminDownloadController::class)->except(['show']);

    // Module 12: Wallet History & Ledger Adjustments
    Route::get('/wallet', [AdminWalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/coin-rules', [AdminWalletController::class, 'updateCoinRules'])->name('wallet.coin-rules');
    Route::get('/wallet/adjust', [AdminWalletController::class, 'adjust'])->name('wallet.adjust');
    Route::post('/wallet/adjust', [AdminWalletController::class, 'storeAdjustment'])->name('wallet.adjust.store');
    Route::post('/wallet/transactions/{transaction}/approve', [AdminWalletController::class, 'approveTransaction'])->name('wallet.transactions.approve');
    Route::post('/wallet/transactions/{transaction}/reject', [AdminWalletController::class, 'rejectTransaction'])->name('wallet.transactions.reject');
    Route::post('/wallet/centres/{centre}/freeze', [AdminWalletController::class, 'toggleFreeze'])->name('wallet.centres.freeze');
    Route::get('/wallet/centres/{centre}/statement', [AdminWalletController::class, 'statement'])->name('wallet.statement');

    // Module 14: Expenses & Operating Costs
    Route::get('/expenses/marketing', [AdminExpenseController::class, 'marketing'])->name('expenses.marketing');
    Route::get('/expenses/marketing/create', [AdminExpenseController::class, 'createMarketing'])->name('expenses.marketing.create');
    Route::post('/expenses/marketing', [AdminExpenseController::class, 'storeMarketing'])->name('expenses.marketing.store');
    Route::get('/expenses/marketing/{marketing}/edit', [AdminExpenseController::class, 'editMarketing'])->name('expenses.marketing.edit');
    Route::put('/expenses/marketing/{marketing}', [AdminExpenseController::class, 'updateMarketing'])->name('expenses.marketing.update');
    Route::delete('/expenses/marketing/{marketing}', [AdminExpenseController::class, 'destroyMarketing'])->name('expenses.marketing.destroy');
    Route::resource('expenses', AdminExpenseController::class)->except(['show']);

    // Module 15: Website CMS
    Route::get('/cms', [AdminCmsController::class, 'index'])->name('cms.index');

    // CMS Notices / Announcements
    Route::get('/cms/notices', [AdminCmsController::class, 'notices'])->name('cms.notices');
    Route::get('/cms/notices/create', [AdminCmsController::class, 'createNotice'])->name('cms.notices.create');
    Route::post('/cms/notices', [AdminCmsController::class, 'storeNotice'])->name('cms.notices.store');
    Route::get('/cms/notices/{notice}/edit', [AdminCmsController::class, 'editNotice'])->name('cms.notices.edit');
    Route::put('/cms/notices/{notice}', [AdminCmsController::class, 'updateNotice'])->name('cms.notices.update');
    Route::delete('/cms/notices/{notice}', [AdminCmsController::class, 'destroyNotice'])->name('cms.notices.destroy');
    Route::post('/cms/notices/{notice}/toggle-status', [AdminCmsController::class, 'toggleNoticeStatus'])->name('cms.notices.toggle-status');

    // CMS Gallery & Visuals
    Route::get('/cms/gallery', [AdminCmsController::class, 'gallery'])->name('cms.gallery');
    Route::get('/cms/gallery/create', [AdminCmsController::class, 'createGallery'])->name('cms.gallery.create');
    Route::post('/cms/gallery', [AdminCmsController::class, 'storeGallery'])->name('cms.gallery.store');
    Route::get('/cms/gallery/{gallery}/edit', [AdminCmsController::class, 'editGallery'])->name('cms.gallery.edit');
    Route::put('/cms/gallery/{gallery}', [AdminCmsController::class, 'updateGallery'])->name('cms.gallery.update');
    Route::delete('/cms/gallery/{gallery}', [AdminCmsController::class, 'destroyGallery'])->name('cms.gallery.destroy');
    Route::post('/cms/gallery/{gallery}/toggle-status', [AdminCmsController::class, 'toggleGalleryStatus'])->name('cms.gallery.toggle-status');

    // CMS Public Inquiries & Leads
    Route::get('/cms/enquiries', [AdminCmsController::class, 'enquiries'])->name('cms.enquiries');
    Route::get('/cms/enquiries/{enquiry}', [AdminCmsController::class, 'showEnquiry'])->name('cms.enquiries.show');
    Route::put('/cms/enquiries/{enquiry}', [AdminCmsController::class, 'updateEnquiryStatus'])->name('cms.enquiries.update');
    Route::delete('/cms/enquiries/{enquiry}', [AdminCmsController::class, 'destroyEnquiry'])->name('cms.enquiries.destroy');

    // CMS Content & Settings
    Route::get('/cms/content', [AdminCmsController::class, 'content'])->name('cms.content');
    Route::post('/cms/content', [AdminCmsController::class, 'updateContent'])->name('cms.content.update');

    // Website CMS (News & Notices, Gallery, Enquiries)

    // Hero Banners & Slider
    Route::post('/banners/{banner}/toggle-status', [AdminBannerController::class, 'toggleStatus'])->name('banners.toggle-status');
    Route::resource('banners', AdminBannerController::class)->except(['show']);

    // Module 16: Notifications & Broadcasting
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create', [AdminNotificationController::class, 'create'])->name('notifications.create');
    Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');
    Route::post('/notifications/{notification}/read', [AdminNotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{notification}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');

    // Module 17: Reports & Analytics
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/students', [AdminReportController::class, 'students'])->name('reports.students');
    Route::get('/reports/students/export', [AdminReportController::class, 'exportStudents'])->name('reports.students.export');
    Route::get('/reports/fees', [AdminReportController::class, 'fees'])->name('reports.fees');
    Route::get('/reports/fees/export', [AdminReportController::class, 'exportFees'])->name('reports.fees.export');
    Route::get('/reports/attendance', [AdminReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('/reports/attendance/export', [AdminReportController::class, 'exportAttendance'])->name('reports.attendance.export');
    Route::get('/reports/exams', [AdminReportController::class, 'exams'])->name('reports.exams');
    Route::get('/reports/exams/export', [AdminReportController::class, 'exportExams'])->name('reports.exams.export');
    Route::get('/reports/expenses', [AdminReportController::class, 'expenses'])->name('reports.expenses');
    Route::get('/reports/expenses/export', [AdminReportController::class, 'exportExpenses'])->name('reports.expenses.export');
    Route::get('/reports/financial', [AdminReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/financial/export', [AdminReportController::class, 'exportFinancial'])->name('reports.financial.export');

    // Module 18: User Management
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    Route::resource('users', AdminUserController::class);

    // Module 19: System Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/setup-subdomains', [AdminSettingController::class, 'setupSubdomains'])->name('settings.setup-subdomains');

    // Authority & Staff Signature / Position / Logo Management
    Route::get('/authority-management', [\App\Http\Controllers\Admin\AdminAuthorityController::class, 'index'])->name('authority.index');
    Route::post('/authority-management', [\App\Http\Controllers\Admin\AdminAuthorityController::class, 'update'])->name('authority.update');

    // Franchise & Course-wise Admission Fee Deduction Setup
    Route::get('/franchise-fees', [\App\Http\Controllers\Admin\AdminFranchiseFeeController::class, 'index'])->name('franchise-fees.index');
    Route::post('/franchise-fees/courses', [\App\Http\Controllers\Admin\AdminFranchiseFeeController::class, 'updateCourseFees'])->name('franchise-fees.courses');
    Route::post('/franchise-fees/overrides', [\App\Http\Controllers\Admin\AdminFranchiseFeeController::class, 'storeOverride'])->name('franchise-fees.override.store');
    Route::delete('/franchise-fees/overrides/{franchiseCourseFee}', [\App\Http\Controllers\Admin\AdminFranchiseFeeController::class, 'destroyOverride'])->name('franchise-fees.override.destroy');

    // Study Notes / PDF Library (Google Drive PDF Viewer Management & Faculty Approval)
    Route::get('/study-pdfs', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'index'])->name('study-pdfs.index');
    Route::post('/study-pdfs', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'store'])->name('study-pdfs.store');
    Route::put('/study-pdfs/{studyPdf}', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'update'])->name('study-pdfs.update');
    Route::get('/study-pdfs/{studyPdf}/preview', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'preview'])->name('study-pdfs.preview');
    Route::get('/study-pdfs/{studyPdf}/stream', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'stream'])->name('study-pdfs.stream');
    Route::post('/study-pdfs/{studyPdf}/toggle', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'toggleStatus'])->name('study-pdfs.toggle');
    Route::post('/study-pdfs/{studyPdf}/toggle-guest', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'toggleGuest'])->name('study-pdfs.toggle-guest');
    Route::post('/study-pdfs/{studyPdf}/approve', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'approve'])->name('study-pdfs.approve');
    Route::post('/study-pdfs/{studyPdf}/reject', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'reject'])->name('study-pdfs.reject');
    Route::delete('/study-pdfs/{studyPdf}', [\App\Http\Controllers\Admin\AdminStudyPdfController::class, 'destroy'])->name('study-pdfs.destroy');

    // Student ID Card Design & Management Approval Gate
    Route::get('/id-card-design', [AdminIdCardDesignController::class, 'index'])->name('id-card-design.index');
    Route::post('/id-card-design/draft', [AdminIdCardDesignController::class, 'saveDraft'])->name('id-card-design.draft');
    Route::post('/id-card-design/approve', [AdminIdCardDesignController::class, 'approve'])->name('id-card-design.approve');
    Route::post('/id-card-design/revert', [AdminIdCardDesignController::class, 'revert'])->name('id-card-design.revert');

    // Module 20: Audit Logs
    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/export', [AdminAuditLogController::class, 'export'])->name('audit-logs.export');
    Route::get('/audit-logs/{auditLog}', [AdminAuditLogController::class, 'show'])->name('audit-logs.show');
});

Route::middleware(['role:super_admin,franchise_owner,centre,staff', 'centre.active'])->prefix('centre')->name('centre.')->group(function () {
    Route::get('/dashboard', [CentreDashboardController::class, 'index'])->name('dashboard');

    // Students & Direct Admission
    Route::get('/students', [CentreStudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [CentreStudentController::class, 'create'])->name('students.create');
    Route::post('/students', [CentreStudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [CentreStudentController::class, 'show'])->name('students.show');
    Route::post('/students/{student}/add-course', [CentreStudentController::class, 'addCourse'])->name('students.add-course');
    Route::get('/students/{student}/edit', [CentreStudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [CentreStudentController::class, 'update'])->name('students.update');
    Route::get('/students/{student}/id-card', [CentreStudentController::class, 'idCard'])->name('students.id-card');
    Route::get('/students/{student}/admission-form', [CentreStudentController::class, 'admissionForm'])->name('students.admission-form');
    Route::get('/students/{student}/marks', [CentreExamController::class, 'studentMarks'])->name('students.marks');

    // Batches & Attendance
    Route::get('/batches', [CentreBatchController::class, 'index'])->name('batches.index');
    Route::get('/batches/create', [CentreBatchController::class, 'create'])->name('batches.create');
    Route::post('/batches', [CentreBatchController::class, 'store'])->name('batches.store');
    Route::get('/batches/{batch}/edit', [CentreBatchController::class, 'edit'])->name('batches.edit');
    Route::put('/batches/{batch}', [CentreBatchController::class, 'update'])->name('batches.update');
    Route::get('/attendance', [CentreBatchController::class, 'dailyAttendanceHub'])->name('attendance.index');
    Route::get('/batches/{batch}/attendance', [CentreBatchController::class, 'attendanceSheet'])->name('batches.attendance');
    Route::post('/batches/{batch}/attendance', [CentreBatchController::class, 'markAttendance'])->name('batches.attendance.mark');
    Route::get('/batches/attendance/report', [CentreBatchController::class, 'attendanceReport'])->name('batches.attendance.report');
    Route::get('/batches/attendance/report/export', [CentreBatchController::class, 'exportAttendanceReport'])->name('batches.attendance.report.export');
    Route::post('/batches/{batch}/enroll', [CentreBatchController::class, 'enrollStudents'])->name('batches.enroll');
    Route::post('/batches/{batch}/unenroll/{student}', [CentreBatchController::class, 'unenrollStudent'])->name('batches.unenroll');

    // Exams, Hall Tickets, Marks Entry & Results
    Route::get('/exams', [CentreExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/hall-tickets', [CentreExamController::class, 'hallTicketsIndex'])->name('exams.hall-tickets.index');
    Route::get('/exams/{exam}/hall-tickets', [CentreExamController::class, 'hallTickets'])->name('exams.hall-tickets');
    Route::get('/exams/{exam}/hall-tickets/student/{student}', [CentreExamController::class, 'singleHallTicket'])->name('exams.hall-tickets.single');
    Route::get('/exams/marks', [CentreExamController::class, 'marksIndex'])->name('exams.marks.index');
    Route::get('/exams/{exam}/marks', [CentreExamController::class, 'marksForm'])->name('exams.marks');
    Route::post('/exams/{exam}/marks', [CentreExamController::class, 'storeMarks'])->name('exams.marks.store');
    Route::get('/exams/results', [CentreExamController::class, 'results'])->name('exams.results');
    Route::get('/exams/results/{result}/marksheet', [CentreExamController::class, 'marksheet'])->name('exams.results.marksheet');

    // Fee Collections, Receipts & Dues
    Route::get('/fees', [CentreFeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/create', [CentreFeeController::class, 'create'])->name('fees.create');
    Route::post('/fees', [CentreFeeController::class, 'store'])->name('fees.store');
    Route::get('/fees/receipts/{receipt}', [CentreFeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/fees/dues', [CentreFeeController::class, 'dues'])->name('fees.dues');

    // Wallet & Top-up Requests
    Route::get('/wallet', [CentreWalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/topup', [CentreWalletController::class, 'topupForm'])->name('wallet.topup');
    Route::get('/wallet/qr', [CentreWalletController::class, 'generateQr'])->name('wallet.qr');
    Route::post('/wallet/topup', [CentreWalletController::class, 'storeTopup'])->name('wallet.topup.store');
    Route::post('/wallet/recharge/initiate', [CentreWalletController::class, 'initiateOnlineRecharge'])->name('wallet.recharge.initiate');
    Route::post('/wallet/recharge/verify', [CentreWalletController::class, 'verifyOnlineRecharge'])->name('wallet.recharge.verify');

    // Downloads & Certificates
    Route::get('/downloads', [CentreDownloadController::class, 'index'])->name('downloads.index');
    Route::get('/downloads/student-certificates', [CentreDownloadController::class, 'studentCertificates'])->name('downloads.student-certificates');
    Route::get('/downloads/student-certificates/create', [CentreDownloadController::class, 'createCertificate'])->name('downloads.student-certificates.create');
    Route::post('/downloads/student-certificates', [CentreDownloadController::class, 'storeCertificate'])->name('downloads.student-certificates.store');
    Route::get('/downloads/student-certificates/{certificate}', [CentreDownloadController::class, 'showStudentCertificate'])->name('downloads.student-certificates.show');
    Route::get('/downloads/certificate', [CentreDownloadController::class, 'certificate'])->name('downloads.certificate');
    Route::get('/downloads/{download}/file', [CentreDownloadController::class, 'downloadFile'])->name('downloads.file');

    // Help & Support Desk
    Route::get('/support', [CentreSupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [CentreSupportController::class, 'create'])->name('support.create');
    Route::post('/support', [CentreSupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [CentreSupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [CentreSupportController::class, 'reply'])->name('support.reply');

    // Profile & Settings
    Route::get('/profile', [CentreProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/director-id-card', [CentreProfileController::class, 'directorIdCard'])->name('profile.director-id-card');
    Route::post('/profile', [CentreProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [CentreProfileController::class, 'changePassword'])->name('profile.change-password');

    // Dedicated Landing Page Customizer
    Route::get('/landing-page', [CentreLandingPageController::class, 'edit'])->name('landing.edit');
    Route::post('/landing-page/update', [CentreLandingPageController::class, 'update'])->name('landing.update');
    Route::post('/landing-page/banners', [CentreLandingPageController::class, 'storeBanner'])->name('landing.banners.store');
    Route::delete('/landing-page/banners/{id}', [CentreLandingPageController::class, 'destroyBanner'])->name('landing.banners.destroy');
    Route::post('/landing-page/gallery', [CentreLandingPageController::class, 'storeGallery'])->name('landing.gallery.store');
    Route::delete('/landing-page/gallery/{id}', [CentreLandingPageController::class, 'destroyGallery'])->name('landing.gallery.destroy');

    // Landing Page Enquiries & Leads
    Route::get('/enquiries', [CentreEnquiryController::class, 'index'])->name('enquiries.index');
    Route::post('/enquiries/{enquiry}/status', [CentreEnquiryController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('/enquiries/{enquiry}', [CentreEnquiryController::class, 'destroy'])->name('enquiries.destroy');
});

Route::middleware(['role:super_admin,student'])->prefix('student')->name('student.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');

    // Profile & ID
    Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [StudentPortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/admission-form', [StudentPortalController::class, 'admissionForm'])->name('admission-form');
    Route::get('/id-card', [StudentPortalController::class, 'idCard'])->name('id-card');
    Route::get('/course', [StudentPortalController::class, 'course'])->name('course');
    Route::get('/schedule', [StudentPortalController::class, 'schedule'])->name('schedule');
    Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
    Route::get('/change-password', [StudentPortalController::class, 'changePasswordForm'])->name('change-password');
    Route::post('/change-password', [StudentPortalController::class, 'changePassword'])->name('change-password.update');

    // Fees & Payments
    Route::get('/fees', [StudentFeeController::class, 'index'])->name('fees');
    Route::get('/fees/list', [StudentFeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/pay', [StudentFeeController::class, 'payFeeForm'])->name('fees.pay');
    Route::post('/fees/initiate', [StudentFeeController::class, 'initiatePayment'])->name('fees.pay.initiate');
    Route::post('/fees/verify', [StudentFeeController::class, 'verifyPayment'])->name('fees.pay.verify');
    Route::post('/fees/pay', [StudentFeeController::class, 'processPayment'])->name('fees.pay.submit');
    Route::get('/fees/history', [StudentFeeController::class, 'history'])->name('fees.history');
    Route::get('/fees/receipts/{id}', [StudentFeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/coins', [StudentFeeController::class, 'coins'])->name('coins');
    Route::post('/coins/redeem', [StudentFeeController::class, 'redeemCoins'])->name('coins.redeem');

    // Academics: Materials, Exams, Results, Certificates
    Route::get('/study-materials', [StudentAcademicController::class, 'studyMaterials'])->name('study-materials');
    Route::get('/study-materials/{id}/download', [StudentAcademicController::class, 'downloadMaterial'])->name('study-materials.download');
    Route::post('/assignments/{material}/submit', [StudentAcademicController::class, 'submitAssignment'])->name('assignments.submit');
    Route::get('/exams', [StudentAcademicController::class, 'exams'])->name('exams');
    Route::get('/exams/{exam_id}/admit-card', [StudentAcademicController::class, 'admitCard'])->name('admit-card');
    Route::get('/results', [StudentAcademicController::class, 'results'])->name('results');
    Route::get('/results/{id}/marksheet', [StudentAcademicController::class, 'marksheet'])->name('marksheet');
    Route::get('/certificates', [StudentAcademicController::class, 'certificates'])->name('certificates');
    Route::get('/certificates/{id}/print', [StudentAcademicController::class, 'printCertificate'])->name('certificates.print');

    // Online Mock Tests & Practice Exams -> Always redirect seamlessly to Study Portal via SSO
    Route::get('/study-portal-sso/{section?}', [StudentDashboardController::class, 'redirectToStudyPortal'])->name('study-portal.sso');
    Route::get('/study', fn (\Illuminate\Http\Request $r) => app(StudentDashboardController::class)->redirectToStudyPortal($r, 'mock-tests'))->name('study.index');
    Route::get('/mock-tests', fn (\Illuminate\Http\Request $r) => app(StudentDashboardController::class)->redirectToStudyPortal($r, 'mock-tests'))->name('mock-tests.index');
    Route::get('/mock-tests/{mock_test}', function (\Illuminate\Http\Request $r, $mock_test) {
        $r->merge(['test_id' => $mock_test]);
        return app(StudentDashboardController::class)->redirectToStudyPortal($r, 'mock-test');
    })->name('mock-tests.show');
    Route::get('/mock-tests/{mock_test}/start', function (\Illuminate\Http\Request $r, $mock_test) {
        $r->merge(['test_id' => $mock_test]);
        return app(StudentDashboardController::class)->redirectToStudyPortal($r, 'mock-test');
    })->name('mock-tests.start');
    Route::post('/mock-tests/{mock_test}/autosave', [PublicMockTestController::class, 'autosave'])->name('mock-tests.autosave');
    Route::post('/mock-tests/{mock_test}/submit', [PublicMockTestController::class, 'submit'])->name('mock-tests.submit');
    Route::get('/mock-tests/attempts/{attempt}/result', function (\Illuminate\Http\Request $r, $attempt) {
        $r->merge(['attempt_id' => $attempt]);
        return app(StudentDashboardController::class)->redirectToStudyPortal($r, 'mock-test-result');
    })->name('mock-tests.result');

    // Support Tickets
    Route::get('/support', [StudentSupportController::class, 'index'])->name('support');
    Route::get('/support/list', [StudentSupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [StudentSupportController::class, 'create'])->name('support.create');
    Route::post('/support', [StudentSupportController::class, 'store'])->name('support.store');
    Route::get('/support/{id}', [StudentSupportController::class, 'show'])->name('support.show');
    Route::post('/support/{id}/reply', [StudentSupportController::class, 'reply'])->name('support.reply');

    // System Notifications
    Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/list', [StudentNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [StudentNotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [StudentNotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
});

// 9. Geo AJAX & Utility Routes
Route::get('/api/districts/{state_id}', [GeoController::class, 'getDistricts'])->name('api.districts');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// 10. Safe Live Server Fallback: serve public storage files if storage:link symlink is missing on live host
Route::get('/storage/{path}', function ($path) {
    $storageFile = storage_path('app/public/' . $path);
    if (file_exists($storageFile) && !is_dir($storageFile)) {
        return response()->file($storageFile);
    }
    $publicFile = public_path($path);
    if (file_exists($publicFile) && !is_dir($publicFile)) {
        return response()->file($publicFile);
    }
    abort(404);
})->where('path', '.*')->name('storage.fallback');
