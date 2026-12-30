<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\CentreWalletTransaction;
use App\Models\FeePayment;
use App\Models\PaymentReceipt;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentCoinTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CoinService
{
    public static function isOnlinePaymentEnabled(): bool
    {
        return Setting::get('online_payment_enabled', '0') === '1';
    }

    public static function coinRateInr(): float
    {
        $rate = (float) Setting::get('coin_rate_inr', '1');
        return $rate > 0 ? $rate : 1.0;
    }

    public static function getCoinCosts(): array
    {
        return [
            'admission'   => max(0, (int) Setting::get('coin_cost_admission', '0')),
            'certificate' => max(0, (int) Setting::get('coin_cost_certificate', '0')),
            'exam'        => max(0, (int) Setting::get('coin_cost_exam', '0')),
        ];
    }

    public static function getOrCreateWallet(Centre $centre): CentreWallet
    {
        return CentreWallet::firstOrCreate(
            ['centre_id' => $centre->id],
            [
                'balance'        => 0.00,
                'total_credited' => 0.00,
                'total_debited'  => 0.00,
                'status'         => 'active',
            ]
        );
    }

    public static function creditCentreCoins(
        Centre $centre,
        float $coins,
        string $referenceNo,
        string $description,
        ?int $adminId = null,
        string $paymentMode = 'cash'
    ): CentreWalletTransaction {
        return DB::transaction(function () use ($centre, $coins, $referenceNo, $description, $adminId, $paymentMode) {
            $wallet = CentreWallet::where('centre_id', $centre->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = self::getOrCreateWallet($centre);
            }

            $newBalance = (float) $wallet->balance + $coins;
            $wallet->update([
                'balance'        => $newBalance,
                'total_credited' => (float) $wallet->total_credited + $coins,
            ]);

            $txn = CentreWalletTransaction::create([
                'centre_id'     => $centre->id,
                'type'          => 'credit',
                'amount'        => $coins,
                'balance_after' => $newBalance,
                'reference_no'  => strtoupper(trim($referenceNo)),
                'payment_mode'  => $paymentMode,
                'description'   => $description,
                'status'        => 'approved',
                'approved_by'   => $adminId,
                'approved_at'   => now(),
            ]);

            AuditLog::record('centre_coins_credited', $txn, null, [
                'centre_id' => $centre->id,
                'coins'     => $coins,
                'balance'   => $newBalance,
                'mode'      => $paymentMode,
            ]);

            return $txn;
        });
    }

    public static function debitCentreCoins(
        Centre $centre,
        float $coins,
        string $referenceNo,
        string $description,
        ?int $actorId = null
    ): CentreWalletTransaction {
        return DB::transaction(function () use ($centre, $coins, $referenceNo, $description, $actorId) {
            $wallet = CentreWallet::where('centre_id', $centre->id)->lockForUpdate()->first();
            if (!$wallet) {
                $wallet = self::getOrCreateWallet($centre);
            }

            if ($wallet->status === 'frozen') {
                throw ValidationException::withMessages([
                    'coins' => 'Academy Coin Wallet is frozen. Please contact Head Office.',
                ]);
            }

            if ((float) $wallet->balance < $coins) {
                throw ValidationException::withMessages([
                    'coins' => "Insufficient Academy Coins. Required: {$coins} Coins, Available: " . number_format((float) $wallet->balance, 0) . " Coins. Please deposit Cash at Head Office or submit a Cash Coin Request.",
                ]);
            }

            $newBalance = (float) $wallet->balance - $coins;
            $wallet->update([
                'balance'       => $newBalance,
                'total_debited' => (float) $wallet->total_debited + $coins,
            ]);

            $txn = CentreWalletTransaction::create([
                'centre_id'     => $centre->id,
                'type'          => 'debit',
                'amount'        => $coins,
                'balance_after' => $newBalance,
                'reference_no'  => strtoupper(trim($referenceNo)),
                'payment_mode'  => 'coins',
                'description'   => $description,
                'status'        => 'approved',
                'approved_by'   => $actorId,
                'approved_at'   => now(),
            ]);

            AuditLog::record('centre_coins_debited', $txn, null, [
                'centre_id' => $centre->id,
                'coins'     => $coins,
                'balance'   => $newBalance,
            ]);

            return $txn;
        });
    }

    public static function awardStudentCoins(
        Student $student,
        int $coins,
        string $reason,
        ?string $referenceNo = null,
        ?int $actorId = null
    ): int {
        if ($coins <= 0) {
            return (int) ($student->coin_balance ?? 0);
        }

        return DB::transaction(function () use ($student, $coins, $reason, $referenceNo, $actorId) {
            $lockedStudent = Student::withoutGlobalScope('centre_isolation')
                ->where('id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newBalance = (int) ($lockedStudent->coin_balance ?? 0) + $coins;
            $lockedStudent->update(['coin_balance' => $newBalance]);
            $student->coin_balance = $newBalance;

            $rate = self::coinRateInr();
            $ref = $referenceNo ?: ('COIN-EARN-' . strtoupper(Str::random(8)));

            StudentCoinTransaction::create([
                'student_id'    => $lockedStudent->id,
                'centre_id'     => $lockedStudent->centre_id,
                'type'          => 'earn',
                'coins'         => $coins,
                'rupee_value'   => round($coins * $rate, 2),
                'balance_after' => $newBalance,
                'reference_no'  => $ref,
                'reason'        => $reason,
                'created_by'    => $actorId,
            ]);

            AuditLog::record('student_coins_awarded', $lockedStudent, null, [
                'student_id' => $lockedStudent->id,
                'coins'      => $coins,
                'reason'     => $reason,
                'balance'    => $newBalance,
            ]);

            return $newBalance;
        });
    }

    /**
     * Redeem student Skill Coins toward an active admission's pending course fee at 1 Coin = ₹1 (100% value).
     */
    public static function redeemStudentCoinsForFee(
        Student $student,
        Admission $admission,
        int $coins,
        string $reason = 'Skill Coins redeemed toward Course Fee',
        ?int $actorId = null
    ): array {
        if ($coins <= 0) {
            throw ValidationException::withMessages([
                'coins' => 'Please enter at least 1 Coin to redeem.',
            ]);
        }

        return DB::transaction(function () use ($student, $admission, $coins, $reason, $actorId) {
            $lockedStudent = Student::withoutGlobalScope('centre_isolation')
                ->where('id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedAdmission = Admission::where('id', $admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            $availableCoins = (int) ($lockedStudent->coin_balance ?? 0);
            if ($availableCoins < $coins) {
                throw ValidationException::withMessages([
                    'coins' => "Insufficient Skill Coins. Available: {$availableCoins} Coins, Requested: {$coins} Coins.",
                ]);
            }

            $rate = self::coinRateInr();
            $redeemAmount = round($coins * $rate, 2);
            $netFee = (float) ($lockedAdmission->net_fee ?: $lockedAdmission->course_fee ?: 0);
            $paidSoFar = (float) ($lockedAdmission->total_paid ?? 0);
            $outstanding = max(0.0, round($netFee - $paidSoFar, 2));

            if ($outstanding <= 0) {
                throw ValidationException::withMessages([
                    'coins' => 'Your course fee is already 100% paid. No pending balance to redeem Coins against.',
                ]);
            }

            if ($redeemAmount > $outstanding) {
                throw ValidationException::withMessages([
                    'coins' => "Redemption value (₹" . number_format($redeemAmount, 2) . ") exceeds pending fee due (₹" . number_format($outstanding, 2) . ").",
                ]);
            }

            $newBalance = $availableCoins - $coins;
            $lockedStudent->update(['coin_balance' => $newBalance]);
            $student->coin_balance = $newBalance;

            $refNo = 'COIN-USE-' . strtoupper(Str::random(8));
            $coinTxn = StudentCoinTransaction::create([
                'student_id'    => $lockedStudent->id,
                'centre_id'     => $lockedStudent->centre_id,
                'type'          => 'use',
                'coins'         => $coins,
                'rupee_value'   => $redeemAmount,
                'balance_after' => $newBalance,
                'reference_no'  => $refNo,
                'reason'        => $reason,
                'created_by'    => $actorId,
            ]);

            $receiptNo = 'RCP-COIN-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $payment = FeePayment::create([
                'receipt_no'      => $receiptNo,
                'student_id'      => $lockedStudent->id,
                'admission_id'    => $lockedAdmission->id,
                'centre_id'       => $lockedAdmission->centre_id ?? $lockedStudent->centre_id,
                'amount'          => $redeemAmount,
                'payment_mode'    => 'coins',
                'payment_date'    => now()->toDateString(),
                'transaction_ref' => $refNo,
                'remarks'         => $reason . " ({$coins} Coins @ ₹" . number_format($rate, 2) . ")",
                'collected_by'    => $actorId,
            ]);

            PaymentReceipt::create([
                'fee_payment_id' => $payment->id,
                'receipt_no'     => $receiptNo,
                'student_id'     => $lockedStudent->id,
                'admission_id'   => $lockedAdmission->id,
                'centre_id'      => $lockedAdmission->centre_id ?? $lockedStudent->centre_id,
                'amount'         => $redeemAmount,
                'payment_mode'   => 'coins',
                'receipt_date'   => now()->toDateString(),
                'qr_token'       => Str::random(32),
            ]);

            // Allocate redeemed amount to pending/partial installments in same transaction
            $remainingToAllocate = $redeemAmount;
            $pendingInstallments = \App\Models\StudentFee::where('admission_id', $lockedAdmission->id)
                ->whereIn('status', ['pending', 'partial'])
                ->orderBy('installment_no')
                ->lockForUpdate()
                ->get();

            foreach ($pendingInstallments as $inst) {
                if ($remainingToAllocate <= 0) break;
                $unpaid = max(0.0, round((float) $inst->amount - (float) $inst->paid_amount, 2));
                if ($unpaid <= 0) continue;

                $alloc = min($remainingToAllocate, $unpaid);
                $newPaid = round((float) $inst->paid_amount + $alloc, 2);
                $inst->update([
                    'paid_amount' => $newPaid,
                    'status'      => $newPaid >= (float) $inst->amount ? 'paid' : 'partial',
                ]);
                $remainingToAllocate = round($remainingToAllocate - $alloc, 2);
            }

            $newTotalPaid = round($paidSoFar + $redeemAmount, 2);
            $lockedAdmission->update([
                'total_paid' => $newTotalPaid,
                'status'     => $newTotalPaid >= $netFee ? 'completed' : $lockedAdmission->status,
            ]);

            AuditLog::record('student_coins_redeemed', $coinTxn, null, [
                'student_id'   => $lockedStudent->id,
                'admission_id' => $lockedAdmission->id,
                'coins_used'   => $coins,
                'rupee_value'  => $redeemAmount,
                'receipt_no'   => $receiptNo,
                'balance'      => $newBalance,
            ]);

            return [
                'transaction' => $coinTxn,
                'payment'     => $payment,
                'new_balance' => $newBalance,
            ];
        });
    }
}
