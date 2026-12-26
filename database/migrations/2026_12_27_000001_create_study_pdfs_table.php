<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_pdfs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191);
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('subject_name', 150)->nullable();
            $table->string('chapter_name', 150)->nullable();
            $table->text('drive_url');
            $table->string('drive_file_id', 191)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'is_active', 'approval_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_pdfs');
    }
};
