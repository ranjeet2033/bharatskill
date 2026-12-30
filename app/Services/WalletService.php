<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\CentreWalletTransaction;
use App\Models\OnlineTransaction;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletService
{
    /**
     * Get configured franchise admission fee deduction per student (Default ₹200).
     */
    /**
     * Resolve required franchise wallet deduction fee using 3-level priority:
     * 1. Specific Franchise + Course override (franchise_course_fees)
     * 2. Course-wise default fee (courses.franchise_registration_fee)
     * 3. Global fallback setting (franchise_admission_commission, default ₹200)
     */
    public static function getRequiredAdmissionFee(?int $centreId = null, ?int $courseId = null): float
    {
        if ($centreId && $courseId) {
            $override = \App\Models\FranchiseCourseFee::where('centre_id', $centreId)
                ->where('course_id', $courseId)
                ->value('admission_fee');
            if ($override !== null) {
                return (float) $override;
            }
        }

        if ($courseId) {
            $courseFee = \App\Models\Course::where('id', $courseId)->value('franchise_registration_fee');
            if ($courseFee !== null) {
                return (float) $courseFee;
            }
        }

        return (float) Setting::get('franchise_admission_commission', 200.00);
    }

    /**
     * Convert an INR fee amount to Academy Coins using the configured coin_rate_inr.
     */
    public static function convertInrToCoins(float $inrAmount): float
    {
        if ($inrAmount <= 0) {
            return 0.0;
        }
        $rate = CoinService::coinRateInr();
        return round($inrAmount / $rate, 2);
    }

    /**
     * Resolve required franchise wallet deduction in Coins:
     * 1. Specific Franchise + Course override (INR -> Coins)
     * 2. Course-wise default fee (INR -> Coins)
     * 3. Optional Admin Coin Rule (coin_cost_admission, already in Coins, if > 0)
     * 4. Global fallback setting (franchise_admission_commission INR -> Coins)
     */
    public static function getRequiredAdmissionCoins(?int $centreId = null, ?int $courseId = null): float
    {
        if ($centreId && $courseId) {
            $override = \App\Models\FranchiseCourseFee::where('centre_id', $centreId)
                ->where('course_id', $courseId)
                ->value('admission_fee');
            if ($override !== null) {
                return self::convertInrToCoins((float) $override);
            }
        }

        if ($courseId) {
            $courseFee = \App\Models\Course::where('id', $courseId)->value('franchise_registration_fee');
            if ($courseFee !== null) {
                return self::convertInrToCoins((float) $courseFee);
            }
        }

        $coinCosts = CoinService::getCoinCosts();
        if (($coinCosts['admission'] ?? 0) > 0) {
            return (float) $coinCosts['admission'];
        }

        return self::convertInrToCoins((float) Setting::get('franchise_admission_commission', 200.00));
    }

    /**
     * Check if centre wallet is active and has sufficient Coin balance for admission fee deduction.
     */
    public static function hasSufficientBalance(int $centreId, ?float $requiredCoins = null, ?int $courseId = null): bool
    {
        $required = $requiredCoins ?? self::getRequiredAdmissionCoins($centreId, $courseId);
        if ($required <= 0) {
            return true;
        }

        $wallet = CentreWallet::where('centre_id', $centreId)->first();
        return $wallet && $wallet->status !== 'frozen' && ((float) $wallet->balance >= $required);
    }

    /**
     * Get current Coin balance for a centre.
     */
    public static function getCentreBalance(int $centreId): float
    {
        $wallet = CentreWallet::where('centre_id', $centreId)->first();
        return $wallet ? (float) $wallet->balance : 0.00;
    }

    /**
     * Deduct franchise admission Coins when a student admission is completed.
     * Prevents duplicate wallet debits and blocks debits on frozen wallets.
     */
    public static function processAdmissionFeeDeduction(Admission $admission, bool $strict = true): bool
    {
        if (empty($admission->centre_id)) {
            return false;
        }

        // 1. Check if admission was already processed
        if ($admission->commission_credited) {
            return false;
        }

        $refNo = "ADM-DEBIT-{$admission->id}";

        // 2. Database transaction with row-level lock
        return DB::transaction(function () use ($admission, $refNo, $strict) {
            // Re-check under lock
            $freshAdmission = Admission::where('id', $admission->id)->lockForUpdate()->first();
            if (!$freshAdmission || $freshAdmission->commission_credited) {
                return false;
            }

            // Check if transaction with this reference already exists
            $existingTxn = CentreWalletTransaction::where('reference_no', $refNo)->first();
            if ($existingTxn) {
                $freshAdmission->update([
                    'commission_credited' => true,
                    'commission_amount'   => $existingTxn->amount,
                ]);
                return false;
            }

            // Resolve required Coins (respecting overrides, coin_cost_admission, and coin_rate_inr)
            $coinAmount = self::getRequiredAdmissionCoins($freshAdmission->centre_id, $freshAdmission->course_id);
            if ($coinAmount <= 0) {
                return false;
            }

            // Lock or create Centre Wallet
            $wallet = CentreWallet::firstOrCreate(
                ['centre_id' => $freshAdmission->centre_id],
                [
                    'balance'        => 0.00,
                    'total_credited' => 0.00,
                    'total_debited'  => 0.00,
                    'status'         => 'active',
                ]
            );

            $wallet = CentreWallet::where('id', $wallet->id)->lockForUpdate()->first();

            if ($wallet->status === 'frozen') {
                throw new \RuntimeException('Centre wallet is currently frozen. Please contact Head Office before registering chargeable admissions.');
            }

            $oldBalance = (float) $wallet->balance;

            // Strict balance enforcement: fail if balance is less than required Coins
            if ($strict && $oldBalance < $coinAmount) {
                throw new \RuntimeException("Insufficient Academy Coins for Centre. Current Balance: " . number_format($oldBalance, 2) . " Coins, Required: " . number_format($coinAmount, 2) . " Coins.");
            }

            $newBalance = $oldBalance - $coinAmount;

            $wallet->balance = $newBalance;
            $wallet->total_debited = (float) $wallet->total_debited + $coinAmount;
            $wallet->save();

            $studentName = $freshAdmission->student?->full_name ?? 'Student';
            $rollNo = $freshAdmission->student?->roll_no ?? "ADM-{$freshAdmission->id}";

            $txn = CentreWalletTransaction::create([
                'centre_id'     => $freshAdmission->centre_id,
                'type'          => 'debit',
                'amount'        => $coinAmount,
                'balance_after' => $newBalance,
                'reference_no'  => $refNo,
                'payment_mode'  => 'coins',
                'description'   => "Admission Coins for Student: {$studentName} ({$rollNo})",
                'approved_by'   => Auth::id() ?? 1,
                'status'        => 'approved',
            ]);

            $freshAdmission->update([
                'commission_credited' => true,
                'commission_amount'   => $coinAmount,
            ]);

            AuditLog::record('wallet_admission_debited', $txn, null, [
                'centre_id'          => $freshAdmission->centre_id,
                'admission_id'       => $freshAdmission->id,
                'student_id'         => $freshAdmission->student_id,
                'coin_amount'        => $coinAmount,
                'coin_rate_inr'      => CoinService::coinRateInr(),
                'new_wallet_balance' => $newBalance,
            ]);

            return true;
        });
    }

    /**
     * Deduct optional Admin Coin Rules (exam, certificate) idempotently by reference_no.
     * Zero-cost settings return false without creating a ledger row.
     */
    public static function processCoinRuleDeduction(
        int $centreId,
        string $ruleKey,
        string $referenceNo,
        string $description
    ): bool {
        $costs = CoinService::getCoinCosts();
        $coinCost = (float) ($costs[$ruleKey] ?? 0);
        if ($coinCost <= 0) {
            return false;
        }

        $ref = strtoupper(trim($referenceNo));

        return DB::transaction(function () use ($centreId, $ruleKey, $coinCost, $ref, $description) {
            if (CentreWalletTransaction::where('reference_no', $ref)->lockForUpdate()->exists()) {
                return false;
            }

            $wallet = CentreWallet::firstOrCreate(
                ['centre_id' => $centreId],
                [
                    'balance'        => 0.00,
                    'total_credited' => 0.00,
                    'total_debited'  => 0.00,
                    'status'         => 'active',
                ]
            );
            $wallet = CentreWallet::where('id', $wallet->id)->lockForUpdate()->first();

            if ($wallet->status === 'frozen') {
                throw new \RuntimeException("Centre wallet is currently frozen. Cannot deduct {$ruleKey} Coins.");
            }

            $oldBalance = (float) $wallet->balance;
            if ($oldBalance < $coinCost) {
                throw new \RuntimeException("Insufficient Academy Coins for {$ruleKey}. Required: " . number_format($coinCost, 2) . " Coins, Available: " . number_format($oldBalance, 2) . " Coins.");
            }

            $newBalance = $oldBalance - $coinCost;
            $wallet->balance = $newBalance;
            $wallet->total_debited = (float) $wallet->total_debited + $coinCost;
            $wallet->save();

            $txn = CentreWalletTransaction::create([
                'centre_id'     => $centreId,
                'type'          => 'debit',
                'amount'        => $coinCost,
                'balance_after' => $newBalance,
                'reference_no'  => $ref,
                'payment_mode'  => 'coins',
                'description'   => $description,
                'approved_by'   => Auth::id() ?? 1,
                'status'        => 'approved',
            ]);

            AuditLog::record("wallet_{$ruleKey}_debited", $txn, null, [
                'centre_id'   => $centreId,
                'rule_key'    => $ruleKey,
                'coin_cost'   => $coinCost,
                'new_balance' => $newBalance,
            ]);

            return true;
        });
    }

    /**
     * Backward-compatible alias for admission wallet processing.
     */
    public static function creditAdmissionCommission(Admission $admission): bool
    {
        return self::processAdmissionFeeDeduction($admission);
    }

    /**
     * Authoritatively credit centre wallet from verified online payment gateway transaction.
     */
    public static function creditFromOnlineRecharge(
        OnlineTransaction $transaction,
        string $gatewayPaymentId,
        string $signature,
        array $gatewayPayload = []
    ): CentreWalletTransaction {
        return DB::transaction(function () use ($transaction, $gatewayPaymentId, $signature, $gatewayPayload) {
            // Lock online transaction row
            $lockedTxn = OnlineTransaction::where('id', $transaction->id)->lockForUpdate()->first();

            if ($lockedTxn->status === 'success') {
                // Find existing wallet transaction for idempotency
                $existing = CentreWalletTransaction::where('reference_no', $lockedTxn->transaction_id)->first();
                if ($existing) {
                    return $existing;
                }
            }

            // Lock or create Centre Wallet
            $centreId = $lockedTxn->centre_id;
            if (!$centreId) {
                throw new \RuntimeException('Online recharge transaction missing associated study centre ID.');
            }

            $wallet = CentreWallet::firstOrCreate(
                ['centre_id' => $centreId],
                [
                    'balance'        => 0.00,
                    'total_credited' => 0.00,
                    'total_debited'  => 0.00,
                    'status'         => 'active',
                ]
            );

            $wallet = CentreWallet::where('id', $wallet->id)->lockForUpdate()->first();

            $amount = (float) $lockedTxn->amount;
            $oldBalance = (float) $wallet->balance;
            $newBalance = $oldBalance + $amount;

            $wallet->balance = $newBalance;
            $wallet->total_credited = (float) $wallet->total_credited + $amount;
            $wallet->save();

            // Mark online transaction as successful
            $lockedTxn->status = 'success';
            $lockedTxn->gateway_payment_id = $gatewayPaymentId;
            $lockedTxn->gateway_signature = $signature;
            $lockedTxn->response_payload = json_encode($gatewayPayload);
            $lockedTxn->save();

            $centreTxn = CentreWalletTransaction::create([
                'centre_id'     => $centreId,
                'type'          => 'credit',
                'amount'        => $amount,
                'balance_after' => $newBalance,
                'reference_no'  => $lockedTxn->transaction_id,
                'description'   => "Online Wallet Recharge via Payment Gateway (Ref: {$gatewayPaymentId})",
                'approved_by'   => Auth::id() ?? 1,
                'status'        => 'approved',
            ]);

            AuditLog::record('wallet_online_recharge', $centreTxn, null, [
                'centre_id'          => $centreId,
                'transaction_id'     => $lockedTxn->transaction_id,
                'gateway_payment_id' => $gatewayPaymentId,
                'amount'             => $amount,
                'new_balance'        => $newBalance,
            ]);

            return $centreTxn;
        });
    }
}
