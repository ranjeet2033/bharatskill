<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('batches') && !Schema::hasColumn('batches', 'faculty_user_id')) {
            Schema::table('batches', function (Blueprint $table) {
                $table->foreignId('faculty_user_id')
                    ->nullable()
                    ->after('course_id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('batches') && Schema::hasColumn('batches', 'faculty_user_id')) {
            Schema::table('batches', function (Blueprint $table) {
                $table->dropConstrainedForeignId('faculty_user_id');
            });
        }
    }
};
