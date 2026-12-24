<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('centre_landing_pages') && !Schema::hasColumn('centre_landing_pages', 'custom_favicon')) {
            Schema::table('centre_landing_pages', function (Blueprint $table) {
                $table->string('custom_favicon')->nullable()->after('custom_logo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('centre_landing_pages') && Schema::hasColumn('centre_landing_pages', 'custom_favicon')) {
            Schema::table('centre_landing_pages', function (Blueprint $table) {
                $table->dropColumn('custom_favicon');
            });
        }
    }
};
