<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('study_pdfs', 'price')) {
            Schema::table('study_pdfs', function (Blueprint $table) {
                $table->decimal('price', 10, 2)->default(0.00)->after('chapter_name');
            });
        }

        if (!Schema::hasTable('study_pdf_purchases')) {
            Schema::create('study_pdf_purchases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('study_pdf_id')->constrained('study_pdfs')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->string('order_id', 120)->nullable();
                $table->string('payment_id', 120)->nullable();
                $table->decimal('amount_paid', 10, 2)->default(0.00);
                $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->index(['study_pdf_id', 'student_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_pdf_purchases');
        if (Schema::hasColumn('study_pdfs', 'price')) {
            Schema::table('study_pdfs', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};
