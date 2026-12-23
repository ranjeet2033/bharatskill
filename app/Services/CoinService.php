<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\CentreWallet;
use App\Models\CentreWalletTransaction;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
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

    public static function awardStudentCoins(Student $student, int $coins, string $reason): int
    {
        if ($coins <= 0) {
            return (int) ($student->coin_balance ?? 0);
        }

        $student->increment('coin_balance', $coins);
        $student->refresh();

        AuditLog::record('student_coins_awarded', $student, null, [
            'student_id' => $student->id,
            'coins'      => $coins,
            'reason'     => $reason,
            'balance'    => $student->coin_balance,
        ]);

        return (int) $student->coin_balance;
    }
}
