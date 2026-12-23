<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('franchise_applications')) {
            Schema::table('franchise_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('franchise_applications', 'workflow_stage')) {
                    $table->string('workflow_stage', 40)->default('applied')->after('status');
                }
                if (!Schema::hasColumn('franchise_applications', 'centre_id')) {
                    $table->unsignedBigInteger('centre_id')->nullable()->after('workflow_stage')->index();
                }
                if (!Schema::hasColumn('franchise_applications', 'documents_json')) {
                    $table->json('documents_json')->nullable()->after('centre_id');
                }
                if (!Schema::hasColumn('franchise_applications', 'missing_documents_note')) {
                    $table->text('missing_documents_note')->nullable()->after('documents_json');
                }
                if (!Schema::hasColumn('franchise_applications', 'agreement_signed_at')) {
                    $table->timestamp('agreement_signed_at')->nullable()->after('missing_documents_note');
                }
                if (!Schema::hasColumn('franchise_applications', 'franchise_fee_amount')) {
                    $table->decimal('franchise_fee_amount', 10, 2)->nullable()->after('agreement_signed_at');
                }
                if (!Schema::hasColumn('franchise_applications', 'franchise_fee_receipt')) {
                    $table->string('franchise_fee_receipt', 100)->nullable()->after('franchise_fee_amount');
                }
                if (!Schema::hasColumn('franchise_applications', 'training_completed_at')) {
                    $table->timestamp('training_completed_at')->nullable()->after('franchise_fee_receipt');
                }
                if (!Schema::hasColumn('franchise_applications', 'activated_at')) {
                    $table->timestamp('activated_at')->nullable()->after('training_completed_at');
                }
                if (!Schema::hasColumn('franchise_applications', 'approval_history')) {
                    $table->json('approval_history')->nullable()->after('activated_at');
                }
            });
        }

        if (Schema::hasTable('exam_results')) {
            Schema::table('exam_results', function (Blueprint $table) {
                if (!Schema::hasColumn('exam_results', 'recheck_status')) {
                    $table->string('recheck_status', 30)->nullable()->after('result_status');
                }
                if (!Schema::hasColumn('exam_results', 'recheck_remarks')) {
                    $table->text('recheck_remarks')->nullable()->after('recheck_status');
                }
                if (!Schema::hasColumn('exam_results', 'recheck_requested_at')) {
                    $table->timestamp('recheck_requested_at')->nullable()->after('recheck_remarks');
                }
            });
        }

        if (Schema::hasTable('certificates')) {
            Schema::table('certificates', function (Blueprint $table) {
                if (!Schema::hasColumn('certificates', 'certificate_issuer_type')) {
                    $table->string('certificate_issuer_type', 40)->default('bharat_skillnova')->after('status');
                }
                if (!Schema::hasColumn('certificates', 'external_awarding_body')) {
                    $table->string('external_awarding_body', 191)->nullable()->after('certificate_issuer_type');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('franchise_applications')) {
            Schema::table('franchise_applications', function (Blueprint $table) {
                $cols = [
                    'workflow_stage', 'centre_id', 'documents_json', 'missing_documents_note',
                    'agreement_signed_at', 'franchise_fee_amount', 'franchise_fee_receipt',
                    'training_completed_at', 'activated_at', 'approval_history',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('franchise_applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
