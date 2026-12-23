<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mock_tests') && !Schema::hasColumn('mock_tests', 'category')) {
            Schema::table('mock_tests', function (Blueprint $table) {
                $table->string('category', 60)->nullable()->after('course_id');
            });
        }

        if (Schema::hasTable('study_materials')) {
            Schema::table('study_materials', function (Blueprint $table) {
                if (!Schema::hasColumn('study_materials', 'category')) {
                    $table->string('category', 60)->nullable()->after('course_id');
                }
                if (!Schema::hasColumn('study_materials', 'is_free')) {
                    $table->boolean('is_free')->default(false)->after('status');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mock_tests') && Schema::hasColumn('mock_tests', 'category')) {
            Schema::table('mock_tests', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }

        if (Schema::hasTable('study_materials')) {
            Schema::table('study_materials', function (Blueprint $table) {
                if (Schema::hasColumn('study_materials', 'is_free')) {
                    $table->dropColumn('is_free');
                }
                if (Schema::hasColumn('study_materials', 'category')) {
                    $table->dropColumn('category');
                }
            });
        }
    }
};
