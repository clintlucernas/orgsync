<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            // SAS Admin Review Status
            $table->enum('sas_approval_status', ['pending', 'under_review', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('status');
            $table->text('sas_comments')->nullable()->after('sas_approval_status');
            $table->string('sas_reviewed_by')->nullable()->after('sas_comments');
            $table->timestamp('sas_reviewed_at')->nullable()->after('sas_reviewed_by');
            
            // Campus Director Review Status
            $table->enum('cd_approval_status', ['pending', 'under_review', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('sas_reviewed_at');
            $table->text('cd_comments')->nullable()->after('cd_approval_status');
            $table->string('cd_reviewed_by')->nullable()->after('cd_comments');
            $table->timestamp('cd_reviewed_at')->nullable()->after('cd_reviewed_by');
            
            // Final Status
            $table->enum('final_status', ['pending', 'sas_review', 'cd_review', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('cd_reviewed_at');
            
            // Document Review Flags
            $table->json('document_review_status')->nullable()->after('final_status');
            $table->boolean('all_documents_verified')->default(false)->after('document_review_status');
            
            // Priority and Notes
            $table->enum('priority_level', ['low', 'normal', 'high', 'urgent'])
                  ->default('normal')
                  ->after('all_documents_verified');
            $table->text('internal_notes')->nullable()->after('priority_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->dropColumn([
                'sas_approval_status',
                'sas_comments',
                'sas_reviewed_by',
                'sas_reviewed_at',
                'cd_approval_status',
                'cd_comments',
                'cd_reviewed_by',
                'cd_reviewed_at',
                'final_status',
                'document_review_status',
                'all_documents_verified',
                'priority_level',
                'internal_notes'
            ]);
        });
    }
};