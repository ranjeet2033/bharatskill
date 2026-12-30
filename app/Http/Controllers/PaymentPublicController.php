<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\OnlineTransaction;
use App\Models\Student;
use App\Services\CoinService;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class PaymentPublicController extends Controller
{
    protected function resolvePublicAdmission(Student $student, ?int $requestedAdmissionId = null): ?Admission
    {
        if ($requestedAdmissionId) {
            return Admission::with('course')
                ->where('student_id', $student->id)
                ->where('id', $requestedAdmissionId)
                ->first();
        }

        return Admission::with('course')
            ->where('student_id', $student->id)
            ->whereIn('status', ['active', 'enrolled'])
            ->orderByDesc('admission_date')
            ->orderByDesc('id')
            ->first()
            ?: Admission::with('course')->where('student_id', $student->id)->latest('id')->first();
    }

    /**
     * Display public fee payment search & payment portal.
     */
    public function index(Request $request)
    {
        $student = null;
        $activeAdmission = null;
        $pendingFee = 0;
        $query = trim((string) ($request->input('roll_no') ?? $request->input('query') ?? ''));

        if (!empty($query)) {
            $student = Student::with(['admissions.course', 'centre', 'admissions.fees'])
                ->where('roll_no', $query)
                ->orWhere('registration_no', $query)
                ->orWhere('mobile', $query)
                ->orWhere('alternate_mobile', $query)
                ->orWhere('email', $query)
                ->first();

            if ($student && $student->admissions->isNotEmpty()) {
                $requestedAdmId = $request->filled('admission_id') ? (int) $request->input('admission_id') : null;
                $activeAdmission = $this->resolvePublicAdmission($student, $requestedAdmId);
                if ($activeAdmission) {
                    $pendingFee = max(0, round((float) $activeAdmission->net_fee - (float) $activeAdmission->total_paid, 2));
                }
            } elseif (!$student) {
                session()->flash('search_not_found', "No student record found matching '{$query}'. Please verify your Roll Number, Registration Number, or Mobile.");
            }
        }

        return view('pages.online-payment', [
            'student'              => $student,
            'activeAdmission'      => $activeAdmission,
            'pendingFee'           => $pendingFee,
            'onlinePaymentEnabled' => CoinService::isOnlinePaymentEnabled(),
        ]);
    }

    /**
     * Initiate server-side order for online payment.
     */
    public function initiateOrder(Request $request)
    {
        if (!CoinService::isOnlinePaymentEnabled()) {
            $msg = 'Online payment is disabled. Please pay course fees in Cash at your Authorized Academy.';
            if ($request->wantsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->route('payment.index')->with('error', $msg);
        }
        $validated = $request->validate([
            'payer_name'      => 'required|string|max:191',
            'payer_mobile'    => 'required|string|max:20',
            'payer_email'     => 'nullable|email|max:191',
            'student_roll_no' => 'nullable|string|max:60',
            'admission_id'    => 'nullable|integer|exists:admissions,id',
            'purpose'         => 'required|string|max:191',
            'amount'          => 'required|numeric|min:10',
            'payment_method'  => 'nullable|string|in:UPI,DebitCard,CreditCard,NetBanking',
        ]);

        $admissionId = null;
        $studentId = null;

        if (!empty($validated['student_roll_no'])) {
            $student = Student::where('roll_no', $validated['student_roll_no'])
                ->orWhere('registration_no', $validated['student_roll_no'])
                ->orWhere('mobile', $validated['student_roll_no'])
                ->first();
            if ($student) {
                $studentId = $student->id;
                $requestedAdmId = !empty($validated['admission_id']) ? (int) $validated['admission_id'] : null;
                $admission = $this->resolvePublicAdmission($student, $requestedAdmId);

                if ($requestedAdmId && !$admission) {
                    $msg = 'Selected admission does not belong to this student.';
                    return $request->wantsJson()
                        ? response()->json(['error' => $msg], 422)
                        : redirect()->route('payment.index')->with('error', $msg);
                }

                if ($admission) {
                    $admissionId = $admission->id;
                    if (str_contains(strtolower($validated['purpose']), 'tuition')) {
                        $outstanding = max(0, round((float) $admission->net_fee - (float) $admission->total_paid, 2));
                        if ((float) $validated['amount'] > $outstanding + 0.001) {
                            $msg = "Payment amount (₹" . number_format((float) $validated['amount'], 2) . ") exceeds the outstanding balance (₹" . number_format($outstanding, 2) . ") for the selected admission.";
                            return $request->wantsJson()
                                ? response()->json(['error' => $msg], 422)
                                : redirect()->route('payment.index')->with('error', $msg);
                        }
                    }
                }
            }
        }

        $publicKey = PaymentGatewayService::getPublicKey();
        if (!app()->runningUnitTests() && (empty($publicKey) || !str_starts_with($publicKey, 'rzp_'))) {
            $msg = 'Online payment gateway is not configured. Please pay fees in Cash at your Authorized Academy or configure Razorpay keys in Admin Settings.';
            if ($request->wantsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->route('payment.index')->with('error', $msg);
        }

        $orderData = PaymentGatewayService::createOrder(
            (float) $validated['amount'],
            $validated['payer_name'],
            $validated['payer_mobile'],
            $validated['payer_email'] ?? null,
            $validated['purpose'],
            $validated['student_roll_no'] ?? null,
            $admissionId,
            $studentId,
            $validated['payment_method'] ?? 'UPI'
        );

        if ($request->wantsJson()) {
            return response()->json($orderData);
        }

        return view('pages.checkout-modal', [
            'order'       => $orderData,
            'transaction' => $orderData['transaction'],
        ]);
    }

    /**
     * Standard online checkout submission and authoritative signature verification.
     */
    public function process(Request $request)
    {
        if (!CoinService::isOnlinePaymentEnabled()) {
            return redirect()->route('payment.index')->with('error', 'Online payment is disabled. Please pay course fees in Cash at your Authorized Academy.');
        }
        $validated = $request->validate([
            'payer_name'         => 'required|string|max:191',
            'payer_mobile'       => 'required|string|max:20',
            'payer_email'        => 'nullable|email|max:191',
            'student_roll_no'    => 'nullable|string|max:60',
            'admission_id'       => 'nullable|integer|exists:admissions,id',
            'purpose'            => 'required|string|max:191',
            'amount'             => 'required|numeric|min:10',
            'payment_method'     => 'required|string|in:UPI,DebitCard,CreditCard,NetBanking',
            'order_id'           => 'nullable|string|max:100',
            'gateway_payment_id' => 'nullable|string|max:100',
            'gateway_signature'  => 'nullable|string|max:255',
        ]);

        $studentId = null;
        $admissionId = null;

        if (!empty($validated['student_roll_no'])) {
            $student = Student::where('roll_no', $validated['student_roll_no'])
                ->orWhere('registration_no', $validated['student_roll_no'])
                ->orWhere('mobile', $validated['student_roll_no'])
                ->first();
            if ($student) {
                $studentId = $student->id;
                $requestedAdmId = !empty($validated['admission_id']) ? (int) $validated['admission_id'] : null;
                $admission = $this->resolvePublicAdmission($student, $requestedAdmId);
                if ($admission) {
                    $admissionId = $admission->id;
                }
            }
        }

        // If order_id is not already created, create server-side order
        $orderId = $validated['order_id'] ?? null;
        if (empty($orderId)) {
            $order = PaymentGatewayService::createOrder(
                (float) $validated['amount'],
                $validated['payer_name'],
                $validated['payer_mobile'],
                $validated['payer_email'] ?? null,
                $validated['purpose'],
                $validated['student_roll_no'] ?? null,
                $admissionId,
                $studentId,
                $validated['payment_method']
            );
            $orderId = $order['order_id'];
        }

        $paymentId = $validated['gateway_payment_id'] ?? null;
        $signature = $validated['gateway_signature'] ?? null;

        // Only auto-generate test payment/signature during automated unit tests
        if (app()->runningUnitTests()) {
            $paymentId = $paymentId ?: ('PAY-' . strtoupper(\Illuminate\Support\Str::random(12)));
            if (empty($signature) && PaymentGatewayService::isSandbox()) {
                $signature = PaymentGatewayService::generateSignature($orderId, $paymentId);
            }
        }

        if (empty($paymentId) || empty($signature)) {
            return back()->withInput()->with('error', 'Payment verification failed: No valid payment confirmation received from gateway. Fees were not credited.');
        }

        // Authoritatively verify signature and reconcile fee ledger transactionally
        $transaction = PaymentGatewayService::reconcilePayment(
            $orderId,
            $paymentId,
            $signature,
            [
                'payment_method' => $validated['payment_method'],
                'verified_at'    => now()->toIso8601String(),
                'ip'             => $request->ip(),
            ]
        );

        if ($transaction->status !== 'success') {
            return redirect()->route('payment.receipt', $transaction->transaction_id)
                ->with('error', 'Payment verification failed: ' . ($transaction->error_message ?? 'Invalid signature'));
        }

        return redirect()->route('payment.receipt', $transaction->transaction_id)
            ->with('success', 'Payment verified and credited successfully!');
    }

    /**
     * Verify payment callback from gateway (Razorpay / Cashfree callback redirect).
     */
    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id'   => 'required_without:order_id|string|nullable',
            'order_id'            => 'required_without:razorpay_order_id|string|nullable',
            'razorpay_payment_id' => 'required_without:gateway_payment_id|string|nullable',
            'gateway_payment_id'  => 'required_without:razorpay_payment_id|string|nullable',
            'razorpay_signature'  => 'required_without:signature|string|nullable',
            'signature'           => 'required_without:razorpay_signature|string|nullable',
        ]);

        $orderId = $validated['razorpay_order_id'] ?? $validated['order_id'];
        $paymentId = $validated['razorpay_payment_id'] ?? $validated['gateway_payment_id'];
        $signature = $validated['razorpay_signature'] ?? $validated['signature'];

        $transaction = PaymentGatewayService::reconcilePayment($orderId, $paymentId, $signature, $request->all());

        if ($transaction->status === 'success') {
            return redirect()->route('payment.receipt', $transaction->transaction_id)
                ->with('success', 'Payment authorized and receipt generated successfully.');
        }

        return redirect()->route('payment.receipt', $transaction->transaction_id)
            ->with('error', 'Payment verification could not be confirmed: ' . ($transaction->error_message ?? 'Signature invalid'));
    }

    /**
     * Webhook endpoint for asynchronous payment gateway notifications with idempotency.
     */
    public function webhook(Request $request)
    {
        $rawPayload = $request->getContent();
        $signatureHeader = $request->header('X-Razorpay-Signature')
            ?? $request->header('x-webhook-signature')
            ?? $request->header('X-Webhook-Signature', '');

        $result = PaymentGatewayService::handleWebhook($rawPayload, $signatureHeader);

        if (!$result['success']) {
            return response()->json($result, 400);
        }

        return response()->json($result, 200);
    }

    /**
     * View computerized payment receipt.
     */
    public function receipt($transaction_id)
    {
        $transaction = OnlineTransaction::where('transaction_id', $transaction_id)->firstOrFail();
        $student = null;
        if ($transaction->student_roll_no) {
            $student = Student::with(['centre', 'admissions.course'])
                ->where('roll_no', $transaction->student_roll_no)
                ->orWhere('registration_no', $transaction->student_roll_no)
                ->first();
        }

        return view('pages.payment-receipt', compact('transaction', 'student'));
    }
}
