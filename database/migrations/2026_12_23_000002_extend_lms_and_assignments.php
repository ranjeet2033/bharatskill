<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('study_materials')) {
            DB::statement("ALTER TABLE study_materials MODIFY COLUMN material_type VARCHAR(30) NOT NULL DEFAULT 'pdf'");

            Schema::table('study_materials', function (Blueprint $table) {
                if (!Schema::hasColumn('study_materials', 'batch_id')) {
                    $table->unsignedBigInteger('batch_id')->nullable()->after('course_id')->index();
                }
                if (!Schema::hasColumn('study_materials', 'due_date')) {
                    $table->date('due_date')->nullable()->after('external_url');
                }
                if (!Schema::hasColumn('study_materials', 'class_link')) {
                    $table->string('class_link', 500)->nullable()->after('due_date');
                }
            });
        }

        if (!Schema::hasTable('assignment_submissions')) {
            Schema::create('assignment_submissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('study_material_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('centre_id')->nullable()->index();
                $table->text('submission_text')->nullable();
                $table->string('file_path', 255)->nullable();
                $table->decimal('marks', 6, 2)->nullable();
                $table->decimal('max_marks', 6, 2)->default(100);
                $table->text('feedback')->nullable();
                $table->unsignedBigInteger('graded_by')->nullable();
                $table->timestamp('graded_at')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
