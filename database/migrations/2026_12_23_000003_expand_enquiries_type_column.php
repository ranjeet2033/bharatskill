<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('enquiries')) {
            DB::statement("ALTER TABLE enquiries MODIFY COLUMN `type` VARCHAR(50) NOT NULL DEFAULT 'general_contact'");
        }
    }

    public function down(): void
    {
        // Preserve column type safely
    }
};
