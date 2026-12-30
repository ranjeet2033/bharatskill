<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\PaymentReceipt;
use App\Models\StudentFee;
use App\Models\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeeService
{
    /**
     * Collect a student fee payment using an atomic database transaction.
     */
    public static function collectPayment(
        Admission $admission,
        float $amount,
        string $paymentMode = 'cash',
        ?int $studentFeeId = null,
        ?string $transactionRef = null,
        ?string $notes = null
    ): PaymentReceipt {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }

        return DB::transaction(function () use ($admission, $amount, $paymentMode, $studentFeeId, $transactionRef, $notes) {
            $lockedAdmission = Admission::where('id', $admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pendingAmount = round((float) $lockedAdmission->net_fee - (float) $lockedAdmission->total_paid, 2);
            if ($amount > $pendingAmount + 0.001) {
                throw new InvalidArgumentException("Payment amount (Rs. {$amount}) exceeds the remaining balance (Rs. {$pendingAmount}).");
            }

            $centreId = $lockedAdmission->centre_id;
            $studentId = $lockedAdmission->student_id;
            $receiptNo = PaymentReceipt::generateReceiptNo($centreId);
            $userId = Auth::id();

            // 1. Validate selected installment ownership & allocate without overpaying any single installment
            if ($studentFeeId) {
                $installment = StudentFee::where('id', $studentFeeId)
                    ->where('admission_id', $lockedAdmission->id)
                    ->lockForUpdate()
                    ->first();

                if (!$installment) {
                    throw new InvalidArgumentException('Selected installment does not belong to this admission.');
                }

                $instUnpaid = max(0.0, round((float) $installment->amount - (float) $installment->paid_amount, 2));
                if ($instUnpaid <= 0) {
                    throw new InvalidArgumentException('Selected installment is already fully paid.');
                }

                $alloc = min($amount, $instUnpaid);
                $newPaid = round((float) $installment->paid_amount + $alloc, 2);
                $installment->update([
                    'paid_amount' => $newPaid,
                    'status' => $newPaid >= (float) $installment->amount ? 'paid' : 'partial',
                ]);

                $remainingToAllocate = round($amount - $alloc, 2);
                if ($remainingToAllocate > 0) {
                    $otherInstallments = StudentFee::where('admission_id', $lockedAdmission->id)
                        ->where('id', '!=', $installment->id)
                        ->whereIn('status', ['pending', 'partial'])
                        ->orderBy('installment_no')
                        ->lockForUpdate()
                        ->get();

                    foreach ($otherInstallments as $other) {
                        $unpaid = max(0.0, round((float) $other->amount - (float) $other->paid_amount, 2));
                        if ($unpaid <= 0) continue;

                        $otherAlloc = min($remainingToAllocate, $unpaid);
                        $otherNewPaid = round((float) $other->paid_amount + $otherAlloc, 2);
                        $other->update([
                            'paid_amount' => $otherNewPaid,
                            'status' => $otherNewPaid >= (float) $other->amount ? 'paid' : 'partial',
                        ]);

                        $remainingToAllocate = round($remainingToAllocate - $otherAlloc, 2);
                        if ($remainingToAllocate <= 0) break;
                    }
                }
            } else {
                // Auto-settle oldest pending installments
                $remainingToAllocate = $amount;
                $pendingInstallments = StudentFee::where('admission_id', $lockedAdmission->id)
                    ->whereIn('status', ['pending', 'partial'])
                    ->orderBy('installment_no')
                    ->lockForUpdate()
                    ->get();

                foreach ($pendingInstallments as $inst) {
                    $unpaid = max(0.0, round((float) $inst->amount - (float) $inst->paid_amount, 2));
                    if ($unpaid <= 0) continue;

                    $alloc = min($remainingToAllocate, $unpaid);
                    $newPaid = round((float) $inst->paid_amount + $alloc, 2);
                    $inst->update([
                        'paid_amount' => $newPaid,
                        'status' => $newPaid >= (float) $inst->amount ? 'paid' : 'partial',
                    ]);

                    $remainingToAllocate = round($remainingToAllocate - $alloc, 2);
                    if ($remainingToAllocate <= 0) break;
                }
            }

            // 2. Create Fee Payment Transaction
            $feePayment = FeePayment::create([
                'student_fee_id' => $studentFeeId,
                'admission_id' => $lockedAdmission->id,
                'student_id' => $studentId,
                'centre_id' => $centreId,
                'receipt_no' => $receiptNo,
                'payment_date' => now()->toDateString(),
                'amount' => $amount,
                'payment_mode' => $paymentMode,
                'transaction_ref' => $transactionRef,
                'collected_by' => $userId,
                'notes' => $notes,
            ]);

            // 3. Update Admission Total Paid from locked row
            $newTotalPaid = round((float) $lockedAdmission->total_paid + $amount, 2);
            $newStatus = $newTotalPaid >= (float) $lockedAdmission->net_fee ? 'completed' : $lockedAdmission->status;
            $lockedAdmission->update([
                'total_paid' => $newTotalPaid,
                'status' => $newStatus,
            ]);
            $admission->total_paid = $newTotalPaid;
            $admission->status = $newStatus;

            // 4. Generate Official Cryptographic Payment Receipt
            $qrToken = hash('sha256', "TEC:REC:{$receiptNo}:{$amount}:" . now()->toIso8601String() . ':' . env('APP_PAYMENT_SALT', 'TECH_ERA_SALT'));
            $receipt = PaymentReceipt::create([
                'fee_payment_id' => $feePayment->id,
                'receipt_no' => $receiptNo,
                'student_id' => $studentId,
                'admission_id' => $lockedAdmission->id,
                'centre_id' => $centreId,
                'amount' => $amount,
                'payment_mode' => $paymentMode,
                'receipt_date' => now()->toDateString(),
                'qr_token' => $qrToken,
                'issued_by' => $userId,
                'notes' => $notes,
            ]);

            // 5. Security Audit Log
            AuditLog::record('fee_collected', $receipt, null, [
                'receipt_no' => $receiptNo,
                'amount' => $amount,
                'admission_id' => $lockedAdmission->id,
                'student_id' => $studentId,
                'payment_mode' => $paymentMode,
            ]);

            // 6. Dispatch System + WhatsApp/SMS Receipt Notification
            try {
                \App\Services\NotificationDispatchService::dispatchFeeReceipt($receipt);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Notification dispatch failed for receipt {$receiptNo}: " . $e->getMessage());
            }

            return $receipt;
        });
    }

    /**
     * Assign fee structure installments to an admission within a transaction.
     */
    public static function assignFeeSchedule(Admission $admission, FeeStructure $structure): void
    {
        DB::transaction(function () use ($admission, $structure) {
            $lockedAdmission = Admission::where('id', $admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            $courseFee = (float) $structure->total_fee;
            $discount = max(0.0, (float) ($lockedAdmission->discount_amount ?? 0));
            $netFee = max(0.0, round($courseFee - $discount, 2));
            $installments = max(1, (int) $structure->installments_count);
            $dueBase = $lockedAdmission->admission_date
                ? \Carbon\Carbon::parse($lockedAdmission->admission_date)
                : now();

            // Clear previous uncollected fees if any
            StudentFee::where('admission_id', $lockedAdmission->id)->where('paid_amount', 0)->delete();

            if ($installments === 1) {
                StudentFee::create([
                    'admission_id'   => $lockedAdmission->id,
                    'student_id'     => $lockedAdmission->student_id,
                    'centre_id'      => $lockedAdmission->centre_id,
                    'installment_no' => 1,
                    'title'          => 'Course Tuition Fee',
                    'due_date'       => $dueBase->toDateString(),
                    'amount'         => $netFee,
                    'paid_amount'    => 0.00,
                    'status'         => 'pending',
                ]);
            } else {
                $admissionFee = min($netFee, (float) $structure->admission_fee);
                $remaining = max(0.0, round($netFee - $admissionFee, 2));
                $installmentAmount = round($remaining / ($installments - 1), 2);

                // 1. Admission installment (Due on admission date)
                StudentFee::create([
                    'admission_id'   => $lockedAdmission->id,
                    'student_id'     => $lockedAdmission->student_id,
                    'centre_id'      => $lockedAdmission->centre_id,
                    'installment_no' => 1,
                    'title'          => 'Admission & Registration Fee',
                    'due_date'       => $dueBase->toDateString(),
                    'amount'         => $admissionFee,
                    'paid_amount'    => 0.00,
                    'status'         => 'pending',
                ]);

                // Remaining installments (monthly)
                $accumulated = $admissionFee;
                for ($i = 2; $i <= $installments; $i++) {
                    $amount = ($i === $installments)
                        ? round($netFee - $accumulated, 2)
                        : $installmentAmount;
                    $accumulated = round($accumulated + $amount, 2);

                    StudentFee::create([
                        'admission_id'   => $lockedAdmission->id,
                        'student_id'     => $lockedAdmission->student_id,
                        'centre_id'      => $lockedAdmission->centre_id,
                        'installment_no' => $i,
                        'title'          => "Tuition Installment #{$i}",
                        'due_date'       => $dueBase->copy()->addMonths($i - 1)->toDateString(),
                        'amount'         => $amount,
                        'paid_amount'    => 0.00,
                        'status'         => 'pending',
                    ]);
                }
            }

            $lockedAdmission->update([
                'course_fee'      => $courseFee,
                'discount_amount' => $discount,
                'net_fee'         => $netFee,
            ]);
            $admission->course_fee = $courseFee;
            $admission->discount_amount = $discount;
            $admission->net_fee = $netFee;

            AuditLog::record('fee_schedule_assigned', $lockedAdmission, null, [
                'fee_structure_id' => $structure->id,
                'course_fee'       => $courseFee,
                'discount_amount'  => $discount,
                'net_fee'          => $netFee,
                'installments'     => $installments,
            ]);
        });
    }

    /**
     * Assign admission fees either via fee structure or direct single-installment.
     */
    public static function assignAdmissionFees(Admission $admission, float $discount = 0.0): void
    {
        $structure = FeeStructure::where('course_id', $admission->course_id)->first();
        $total = (float) $admission->net_fee;
        if ($total <= 0) {
            $total = $structure ? (float) $structure->total_fee : (float) $admission->course_fee;
            $total = max(0, $total - $discount);
            $admission->update(['net_fee' => $total, 'discount_amount' => $discount]);
        }

        if ($structure && $structure->installments_count > 1) {
            $installments = max(1, $structure->installments_count);
            $admissionFee = min($total, (float) $structure->admission_fee);
            $remaining = max(0, $total - $admissionFee);
            $installmentAmount = round($remaining / max(1, $installments - 1), 2);

            StudentFee::where('admission_id', $admission->id)->where('paid_amount', 0)->delete();

            // 1. First installment
            StudentFee::create([
                'admission_id' => $admission->id,
                'student_id' => $admission->student_id,
                'centre_id' => $admission->centre_id,
                'installment_no' => 1,
                'title' => 'Admission & Registration Fee',
                'due_date' => $admission->admission_date ?? now(),
                'amount' => $admissionFee,
                'paid_amount' => 0.00,
                'status' => 'pending',
            ]);

            $accumulated = $admissionFee;
            for ($i = 2; $i <= $installments; $i++) {
                $amount = ($i === $installments) ? ($total - $accumulated) : $installmentAmount;
                $accumulated += $amount;

                StudentFee::create([
                    'admission_id' => $admission->id,
                    'student_id' => $admission->student_id,
                    'centre_id' => $admission->centre_id,
                    'installment_no' => $i,
                    'title' => "Tuition Installment #{$i}",
                    'due_date' => $admission->admission_date ? \Carbon\Carbon::parse($admission->admission_date)->addMonths($i - 1) : now()->addMonths($i - 1),
                    'amount' => $amount,
                    'paid_amount' => 0.00,
                    'status' => 'pending',
                ]);
            }
        } else {
            StudentFee::where('admission_id', $admission->id)->where('paid_amount', 0)->delete();
            StudentFee::create([
                'admission_id' => $admission->id,
                'student_id' => $admission->student_id,
                'centre_id' => $admission->centre_id,
                'installment_no' => 1,
                'title' => 'Course Tuition Fee',
                'due_date' => $admission->admission_date ?? now(),
                'amount' => $total,
                'paid_amount' => 0.00,
                'status' => 'pending',
            ]);
        }
    }

    /**
     * Convenience alias for assigning fees to an admission.
     */
    public static function assignFee($param1, $param2 = null, $param3 = null, $param4 = null): void
    {
        if ($param1 instanceof Admission) {
            self::assignAdmissionFees($param1, (float) ($param2 ?? 0));
        } elseif ($param1 instanceof \App\Models\Student && $param2 instanceof \App\Models\Course) {
            $admission = Admission::where('student_id', $param1->id)
                ->where('course_id', $param2->id)
                ->latest()
                ->first();
            if ($admission) {
                self::assignAdmissionFees($admission, (float) ($param4 ?? 0));
            }
        }
    }

    /**
     * Assign custom installment schedule with due dates, concessions, and approved adjustments.
     */
    public static function assignCustomSchedule(
        Admission $admission,
        float $courseFee,
        float $concessionAmount,
        array $installments,
        ?string $adjustmentReason = null
    ): void {
        DB::transaction(function () use ($admission, $courseFee, $concessionAmount, $installments, $adjustmentReason) {
            $lockedAdmission = Admission::where('id', $admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            $netFee = max(0.0, round($courseFee - $concessionAmount, 2));

            // Clear previous unpaid installments
            StudentFee::where('admission_id', $lockedAdmission->id)
                ->where('paid_amount', '<=', 0)
                ->delete();

            // Preserve already-paid installments & their FeePayment links, normalizing amount to paid_amount
            $paidRows = StudentFee::where('admission_id', $lockedAdmission->id)
                ->where('paid_amount', '>', 0)
                ->orderBy('installment_no')
                ->lockForUpdate()
                ->get();

            $alreadyPaidSum = 0.0;
            $index = 1;
            foreach ($paidRows as $paidRow) {
                $paidVal = round((float) $paidRow->paid_amount, 2);
                $paidRow->update([
                    'installment_no' => $index++,
                    'amount'         => $paidVal,
                    'status'         => 'paid',
                ]);
                $alreadyPaidSum = round($alreadyPaidSum + $paidVal, 2);
            }

            if ($netFee + 0.001 < $alreadyPaidSum) {
                throw new InvalidArgumentException("Revised net fee (Rs. {$netFee}) cannot be less than already paid amount (Rs. {$alreadyPaidSum}).");
            }

            $newStatus = $alreadyPaidSum >= $netFee
                ? 'completed'
                : ($lockedAdmission->status === 'completed' ? 'active' : $lockedAdmission->status);

            // Update admission financial summary
            $lockedAdmission->update([
                'course_fee'      => $courseFee,
                'discount_amount' => $concessionAmount,
                'net_fee'         => $netFee,
                'status'          => $newStatus,
                'remarks'         => $adjustmentReason ? ($lockedAdmission->remarks . ' | Concession: ' . $adjustmentReason) : $lockedAdmission->remarks,
            ]);

            // Allocate only the remaining unpaid balance across the revised schedule
            $remainingToOffset = $alreadyPaidSum;
            foreach ($installments as $inst) {
                $amount = round((float) ($inst['amount'] ?? 0), 2);
                if ($amount <= 0) continue;

                if ($remainingToOffset > 0) {
                    $consumed = min($remainingToOffset, $amount);
                    $amount = round($amount - $consumed, 2);
                    $remainingToOffset = round($remainingToOffset - $consumed, 2);
                }

                if ($amount <= 0) continue;

                StudentFee::create([
                    'admission_id'   => $lockedAdmission->id,
                    'student_id'     => $lockedAdmission->student_id,
                    'centre_id'      => $lockedAdmission->centre_id,
                    'installment_no' => $index,
                    'title'          => $inst['title'] ?? "Instalment #{$index}",
                    'due_date'       => $inst['due_date'] ?? now()->addMonths($index - 1)->toDateString(),
                    'amount'         => $amount,
                    'paid_amount'    => 0.00,
                    'status'         => 'pending',
                ]);
                $index++;
            }

            AuditLog::record('fee_schedule_adjusted', $lockedAdmission, null, [
                'course_fee'        => $courseFee,
                'concession_amount' => $concessionAmount,
                'net_fee'           => $netFee,
                'already_paid'      => $alreadyPaidSum,
                'installments_count'=> count($installments),
                'reason'            => $adjustmentReason,
            ]);
        });
    }

    /**
     * Auto-reconcile admissions where total_paid > 0 but payment ledger rows are missing.
     */
    public static function reconcileAdmissionPayments(Admission $admission): void
    {
        if ((float) $admission->total_paid <= 0) {
            // Also ensure installment schedule exists if missing
            if (StudentFee::where('admission_id', $admission->id)->doesntExist() && (float) $admission->net_fee > 0) {
                self::assignAdmissionFees($admission, (float) $admission->discount_amount);
            }
            return;
        }

        $existingPaymentsCount = FeePayment::where('admission_id', $admission->id)->count();
        if ($existingPaymentsCount > 0) {
            return;
        }

        DB::transaction(function () use ($admission) {
            // Ensure student fees schedule exists
            if (StudentFee::where('admission_id', $admission->id)->doesntExist()) {
                self::assignAdmissionFees($admission, (float) $admission->discount_amount);
            }

            $paidAmount = (float) $admission->total_paid;
            $centreId = $admission->centre_id ?: 1;
            $receiptNo = PaymentReceipt::generateReceiptNo($centreId);
            $date = $admission->admission_date ? \Carbon\Carbon::parse($admission->admission_date)->toDateString() : now()->toDateString();

            // 1. First installment
            $firstInstallment = StudentFee::where('admission_id', $admission->id)->orderBy('installment_no')->first();
            $studentFeeId = $firstInstallment ? $firstInstallment->id : null;

            $payment = FeePayment::create([
                'student_fee_id'  => $studentFeeId,
                'admission_id'    => $admission->id,
                'student_id'      => $admission->student_id,
                'centre_id'       => $centreId,
                'receipt_no'      => $receiptNo,
                'payment_date'    => $date,
                'amount'          => $paidAmount,
                'payment_mode'    => 'cash',
                'transaction_ref' => 'INIT-ADM-' . $admission->id,
                'notes'           => $admission->remarks ?: 'Initial admission fee payment',
            ]);

            PaymentReceipt::create([
                'fee_payment_id' => $payment->id,
                'receipt_no'     => $receiptNo,
                'student_id'     => $admission->student_id,
                'admission_id'   => $admission->id,
                'centre_id'      => $centreId,
                'amount'         => $paidAmount,
                'payment_mode'   => 'cash',
                'receipt_date'   => $date,
                'qr_token'       => \Illuminate\Support\Str::random(40),
                'notes'          => 'Initial admission fee payment',
            ]);

            // Settle installments with paid amount
            $unpaidFees = StudentFee::where('admission_id', $admission->id)->orderBy('installment_no')->get();
            $remaining = $paidAmount;
            foreach ($unpaidFees as $fee) {
                if ($remaining <= 0) break;
                $unpaid = (float) $fee->amount - (float) $fee->paid_amount;
                if ($unpaid <= 0) continue;

                $alloc = min($remaining, $unpaid);
                $newPaid = (float) $fee->paid_amount + $alloc;
                $fee->update([
                    'paid_amount' => $newPaid,
                    'status'      => $newPaid >= (float) $fee->amount ? 'paid' : 'partial',
                ]);
                $remaining -= $alloc;
            }
        });
    }
}
