<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('courses', 'franchise_registration_fee')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->decimal('franchise_registration_fee', 10, 2)->nullable();
            });
        }

        if (!Schema::hasTable('franchise_course_fees')) {
            Schema::create('franchise_course_fees', function (Blueprint $table) {
                $table->id();
                $table->foreignId('centre_id')->constrained('centres')->cascadeOnDelete();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->decimal('admission_fee', 10, 2);
                $table->timestamps();

                $table->unique(['centre_id', 'course_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('franchise_course_fees');
        if (Schema::hasColumn('courses', 'franchise_registration_fee')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('franchise_registration_fee');
            });
        }
    }
};
