<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('student_coin_transactions')) {
            Schema::create('student_coin_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->foreignId('centre_id')->nullable()->constrained('centres')->nullOnDelete();
                $table->string('type', 16)->default('earn'); // earn, use
                $table->integer('coins');
                $table->decimal('rupee_value', 10, 2);
                $table->integer('balance_after')->default(0);
                $table->string('reference_no', 80)->nullable();
                $table->string('reason', 255);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index(['student_id', 'type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_coin_transactions');
    }
};
