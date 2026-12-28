<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_pdfs', function (Blueprint $table) {
            if (!Schema::hasColumn('study_pdfs', 'file_path')) {
                $table->string('file_path', 500)->nullable()->after('drive_file_id');
            }
            if (!Schema::hasColumn('study_pdfs', 'is_guest_allowed')) {
                $table->boolean('is_guest_allowed')->default(false)->after('price');
            }
            $table->text('drive_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('study_pdfs', function (Blueprint $table) {
            if (Schema::hasColumn('study_pdfs', 'file_path')) {
                $table->dropColumn('file_path');
            }
            if (Schema::hasColumn('study_pdfs', 'is_guest_allowed')) {
                $table->dropColumn('is_guest_allowed');
            }
        });
    }
};
