<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\StudyPdf;
use App\Models\StudyPdfPurchase;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StudyPdfLibraryController extends Controller
{
    protected function sessionKey(StudyPdf $studyPdf, int $studentId): string
    {
        return "unlocked_study_pdf_{$studyPdf->id}_{$studentId}";
    }

    public function index(Request $request)
    {
        $student = (Auth::check() && Auth::user()->isStudent())
            ? Auth::user()->student?->load(['centre', 'admissions.course'])
            : null;

        $isRegistered = (bool) $student;
        $isFeePaid = $student ? StudyPdf::isStudentFeePaid($student) : false;

        $studentCourseIds = $student
            ? $student->admissions->pluck('course_id')->filter()->unique()->values()->all()
            : [];

        $query = StudyPdf::visibleToStudents()->with('course')->orderBy('sort_order')->latest();

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        } elseif ($isRegistered && !empty($studentCourseIds) && !$request->boolean('all')) {
            $query->where(function ($q) use ($studentCourseIds) {
                $q->whereIn('course_id', $studentCourseIds)
                  ->orWhereNull('course_id');
            });
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('subject_name', 'like', "%{$q}%")
                    ->orWhere('chapter_name', 'like', "%{$q}%");
            });
        }

        $pdfs = $query->paginate(24)->withQueryString();
        $courses = Course::where('status', true)->orderBy('course_name')->get();

        $unlockedIds = [];
        $purchasedIds = [];
        if ($student) {
            $purchasedIds = StudyPdfPurchase::where('student_id', $student->id)
                ->where('status', 'completed')
                ->pluck('study_pdf_id')
                ->unique()
                ->values()
                ->all();

            if ($isFeePaid) {
                foreach ($pdfs as $pdf) {
                    if ($request->session()->get($this->sessionKey($pdf, $student->id)) === true) {
                        $unlockedIds[] = $pdf->id;
                    }
                }
            }
        }

        $razorpayKey = PaymentGatewayService::getPublicKey();
        $isSandbox = PaymentGatewayService::isSandbox();
        $layout = $isRegistered ? 'layouts.student' : 'layouts.app';

        return view('pages.pdf_library.index', compact(
            'pdfs',
            'courses',
            'student',
            'isRegistered',
            'isFeePaid',
            'unlockedIds',
            'purchasedIds',
            'razorpayKey',
            'isSandbox',
            'layout'
        ));
    }

    public function unlock(Request $request, StudyPdf $studyPdf)
    {
        if (!$studyPdf->is_active || $studyPdf->approval_status !== 'approved') {
            abort(404, 'Study PDF not available.');
        }

        // 1. Registered Student check
        if (!Auth::check() || !Auth::user()->isStudent() || !Auth::user()->student) {
            return redirect()->route('study.login')
                ->with('error', 'Please login with your Registered Student account to open Study Notes PDFs.');
        }

        $student = Auth::user()->student;

        // 2. Fee Paid check (BEFORE DOB check!)
        if (!StudyPdf::isStudentFeePaid($student)) {
            return redirect()->route('study.pdf-library.index')
                ->with('error', 'Please clear your fees to access study notes.');
        }

        // 3. Optional per-PDF Paid Price check
        if ($studyPdf->isPaid() && !$studyPdf->isPurchasedByStudent($student->id)) {
            return redirect()->route('study.pdf-library.index')
                ->with('error', 'Please purchase this PDF (₹' . number_format((float) $studyPdf->price, 2) . ') to unlock it.');
        }

        // 4. DOB password check (strictly matched against logged-in student's own DOB)
        $validated = $request->validate([
            'dob' => 'required|string|max:20',
        ]);

        if (!StudyPdf::matchesStudentDob($student, $validated['dob'])) {
            return redirect()->route('study.pdf-library.index')
                ->with('error', 'Wrong Date of Birth! Please enter your registered DOB in DD-MM-YYYY format.');
        }

        $request->session()->put($this->sessionKey($studyPdf, $student->id), true);

        return redirect()->route('study.pdf-library.view', $studyPdf->id);
    }

    public function view(Request $request, StudyPdf $studyPdf)
    {
        if (!$studyPdf->is_active || $studyPdf->approval_status !== 'approved') {
            abort(404, 'Study PDF not available.');
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        // If NOT guest-accessible, enforce Registered Student + Fee Paid + Paid PDF + DOB
        if (!$studyPdf->isGuestAccessible()) {
            if (!$student) {
                return redirect()->route('study.login')
                    ->with('error', 'Please login with your Registered Student account to open Study Notes PDFs.');
            }

            if (!StudyPdf::isStudentFeePaid($student)) {
                return redirect()->route('study.pdf-library.index')
                    ->with('error', 'Please clear your fees to access study notes.');
            }

            if ($studyPdf->isPaid() && !$studyPdf->isPurchasedByStudent($student->id)) {
                return redirect()->route('study.pdf-library.index')
                    ->with('error', 'Please purchase this PDF (₹' . number_format((float) $studyPdf->price, 2) . ') to unlock it.');
            }

            if ($request->session()->get($this->sessionKey($studyPdf, $student->id)) !== true) {
                return redirect()->route('study.pdf-library.index')
                    ->with('error', 'Please enter your Date of Birth (DD-MM-YYYY) to unlock this PDF.');
            }
        }

        $previewUrl = $studyPdf->preview_url;
        $isUploadedPdf = false;
        if (!$previewUrl && $studyPdf->hasUploadedFile()) {
            $previewUrl = route('study.pdf-library.stream', $studyPdf->id);
            $isUploadedPdf = true;
        }

        if (!$previewUrl) {
            return redirect()->route('study.pdf-library.index')
                ->with('error', 'PDF viewer source is invalid or missing. Please contact support.');
        }

        return view('pages.pdf_library.viewer', [
            'pdf'           => $studyPdf->load('course'),
            'student'       => $student,
            'previewUrl'    => $previewUrl,
            'isUploadedPdf' => $isUploadedPdf,
        ]);
    }

    /**
     * Stream an uploaded Study PDF strictly inline (no download attachment) after access check.
     */
    public function stream(Request $request, StudyPdf $studyPdf)
    {
        if (!$studyPdf->is_active || $studyPdf->approval_status !== 'approved' || !$studyPdf->hasUploadedFile()) {
            abort(404);
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        if (!$studyPdf->isGuestAccessible()) {
            if (!$student || !StudyPdf::isStudentFeePaid($student)) {
                abort(403, 'Unauthorized');
            }
            if ($studyPdf->isPaid() && !$studyPdf->isPurchasedByStudent($student->id)) {
                abort(403, 'Payment required');
            }
            if ($request->session()->get($this->sessionKey($studyPdf, $student->id)) !== true) {
                abort(403, 'DOB unlock required');
            }
        }

        $disk = $studyPdf->uploadedFileDisk();
        if (!$disk) {
            abort(404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk($disk)->path($studyPdf->file_path);

        return response()->file($fullPath, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="' . Str::slug($studyPdf->title) . '.pdf"',
            'Cache-Control'          => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'                 => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Initiate Razorpay / Sandbox checkout for a Paid Google Drive Study PDF.
     */
    public function checkoutInitiate(Request $request, StudyPdf $studyPdf)
    {
        if (!$studyPdf->is_active || $studyPdf->approval_status !== 'approved') {
            return response()->json(['success' => false, 'message' => 'PDF not available.'], 404);
        }

        if (!Auth::check() || !Auth::user()->isStudent() || !Auth::user()->student) {
            return response()->json(['success' => false, 'message' => 'Please login as a Registered Student.'], 401);
        }

        $student = Auth::user()->student;
        if (!StudyPdf::isStudentFeePaid($student)) {
            return response()->json(['success' => false, 'message' => 'Please clear your fees to access study notes.'], 403);
        }

        if ($studyPdf->isFree() || $studyPdf->isPurchasedByStudent($student->id)) {
            return response()->json(['success' => true, 'already_unlocked' => true]);
        }

        $amount = (float) $studyPdf->price;
        $orderId = 'pdf_order_' . date('Ymd') . '_' . strtolower(Str::random(10));
        $publicKey = PaymentGatewayService::getPublicKey();
        $secret = PaymentGatewayService::getKeySecret();

        if (!app()->runningUnitTests() && (empty($publicKey) || !str_starts_with($publicKey, 'rzp_'))) {
            return response()->json([
                'success' => false,
                'message' => 'Online payment gateway is not configured yet. Please contact Head Office.',
            ], 422);
        }

        if (str_starts_with($publicKey, 'rzp_') && !empty($secret) && $secret !== 'TECH_ERA_SECURE_SALT_KEY_2026') {
            try {
                $resp = Http::withBasicAuth($publicKey, $secret)
                    ->timeout(10)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount'   => (int) round($amount * 100),
                        'currency' => 'INR',
                        'receipt'  => 'SPDF-' . $studyPdf->id . '-' . time(),
                        'notes'    => [
                            'study_pdf_id' => (string) $studyPdf->id,
                            'student_id'   => (string) $student->id,
                        ],
                    ]);
                if (!$resp->successful() || empty($resp->json('id'))) {
                    Log::warning('StudyPdf Razorpay order unsuccessful', ['status' => $resp->status(), 'body' => $resp->body()]);
                    return response()->json([
                        'success'   => false,
                        'retryable' => true,
                        'message'   => 'Payment gateway could not create an order. Please try again.',
                    ], 502);
                }
                $orderId = $resp->json('id');
            } catch (\Throwable $e) {
                Log::warning('StudyPdf Razorpay order error: ' . $e->getMessage());
                return response()->json([
                    'success'   => false,
                    'retryable' => true,
                    'message'   => 'Payment gateway connection failed. Please try again.',
                ], 502);
            }
        }

        $purchase = StudyPdfPurchase::create([
            'study_pdf_id' => $studyPdf->id,
            'student_id'   => $student->id,
            'order_id'     => $orderId,
            'amount_paid'  => $amount,
            'status'       => 'pending',
        ]);

        return response()->json([
            'success'      => true,
            'purchase_id'  => $purchase->id,
            'order_id'     => $orderId,
            'amount_paise' => (int) round($amount * 100),
            'amount'       => $amount,
            'currency'     => 'INR',
            'key_id'       => $publicKey,
            'pdf_title'    => $studyPdf->title,
            'is_sandbox'   => PaymentGatewayService::isSandbox(),
            'student_name' => $student->full_name,
            'student_email'=> $student->email ?? '',
            'student_phone'=> $student->mobile ?? '',
        ]);
    }

    /**
     * Verify Razorpay / Sandbox payment for a Paid Study PDF.
     */
    public function checkoutVerify(Request $request, StudyPdf $studyPdf)
    {
        if (!Auth::check() || !Auth::user()->isStudent() || !Auth::user()->student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $student = Auth::user()->student;
        $validated = $request->validate([
            'purchase_id'         => 'required|exists:study_pdf_purchases,id',
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'nullable|string',
        ]);

        $purchase = StudyPdfPurchase::where('id', $validated['purchase_id'])
            ->where('study_pdf_id', $studyPdf->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        // Preserve completed status on duplicate callback (idempotent)
        if ($purchase->status === 'completed') {
            return response()->json([
                'success' => true,
                'message' => 'Payment already verified! Enter your Date of Birth (DD-MM-YYYY) to view the PDF.',
            ]);
        }

        // Verify callback matches stored purchase order ID
        if (empty($purchase->order_id) || !hash_equals((string) $purchase->order_id, (string) $validated['razorpay_order_id'])) {
            return response()->json(['success' => false, 'message' => 'Order ID mismatch.'], 400);
        }

        if (!app()->runningUnitTests() || !PaymentGatewayService::isSandbox()) {
            $secret = PaymentGatewayService::getKeySecret();
            $expected = hash_hmac('sha256', $purchase->order_id . '|' . $validated['razorpay_payment_id'], (string) $secret);
            if (empty($validated['razorpay_signature']) || !hash_equals($expected, $validated['razorpay_signature'])) {
                $purchase->update(['status' => 'failed']);
                return response()->json(['success' => false, 'message' => 'Invalid payment signature.'], 400);
            }
        }

        $purchase->update([
            'payment_id' => $validated['razorpay_payment_id'],
            'status'     => 'completed',
            'paid_at'    => now(),
        ]);

        AuditLog::record('study_pdf_purchased', $purchase, null, [
            'student_id'   => $student->id,
            'study_pdf_id' => $studyPdf->id,
            'amount'       => $purchase->amount_paid,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment successful! Now enter your Date of Birth (DD-MM-YYYY) to view the PDF.',
        ]);
    }
}
