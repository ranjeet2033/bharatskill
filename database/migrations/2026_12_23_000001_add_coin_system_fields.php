<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'coin_balance')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedInteger('coin_balance')->default(0)->after('status');
            });
        }

        if (Schema::hasTable('settings')) {
            $defaults = [
                'online_payment_enabled' => '0',
                'cash_payment_only'      => '1',
                'coin_rate_inr'          => '1',
                'coin_cost_admission'    => '0',
                'coin_cost_certificate'  => '0',
                'coin_cost_exam'         => '0',
            ];

            foreach ($defaults as $key => $val) {
                $exists = DB::table('settings')->where('key', $key)->exists();
                if ($exists) {
                    if (in_array($key, ['online_payment_enabled', 'cash_payment_only'], true)) {
                        DB::table('settings')->where('key', $key)->update(['value' => $val, 'updated_at' => now()]);
                    }
                } else {
                    DB::table('settings')->insert([
                        'key'        => $key,
                        'value'      => $val,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'coin_balance')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('coin_balance');
            });
        }
    }
};
