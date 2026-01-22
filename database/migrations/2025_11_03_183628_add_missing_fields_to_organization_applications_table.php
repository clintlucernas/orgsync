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
            // Add fields that were missing when we recreated the table
            if (!Schema::hasColumn('organization_applications', 'organization_email')) {
                $table->string('organization_email')->nullable()->after('abbreviation');
            }
            
            if (!Schema::hasColumn('organization_applications', 'president_email')) {
                $table->string('president_email')->nullable()->after('contact_number');
            }
            
            if (!Schema::hasColumn('organization_applications', 'email_address')) {
                $table->string('email_address')->nullable()->after('president_email');
            }
            
            if (!Schema::hasColumn('organization_applications', 'student_id_number')) {
                $table->string('student_id_number')->nullable()->after('facebook_account');
            }
            
            if (!Schema::hasColumn('organization_applications', 'student_id_photo_path')) {
                $table->string('student_id_photo_path')->nullable()->after('student_id_number');
            }
            
            if (!Schema::hasColumn('organization_applications', 'cor_file_path')) {
                $table->string('cor_file_path')->nullable()->after('student_id_photo_path');
            }
            
            if (!Schema::hasColumn('organization_applications', 'username')) {
                $table->string('username')->nullable()->after('cor_file_path');
            }
            
            if (!Schema::hasColumn('organization_applications', 'password')) {
                $table->string('password')->nullable()->after('username');
            }
            
            if (!Schema::hasColumn('organization_applications', 'applied_at')) {
                $table->timestamp('applied_at')->nullable()->after('password');
            }
            
            // Additional fields for the approval system
            if (!Schema::hasColumn('organization_applications', 'application_stage')) {
                $table->string('application_stage')->default('submitted')->after('status');
            }
            
            if (!Schema::hasColumn('organization_applications', 'status_timeline')) {
                $table->json('status_timeline')->nullable()->after('application_stage');
            }
            
            if (!Schema::hasColumn('organization_applications', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('status_timeline');
            }
            
            if (!Schema::hasColumn('organization_applications', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('submitted_at');
            }
            
            if (!Schema::hasColumn('organization_applications', 'approved_rejected_at')) {
                $table->timestamp('approved_rejected_at')->nullable()->after('reviewed_at');
            }
            
            // Organization details
            if (!Schema::hasColumn('organization_applications', 'organization_type')) {
                $table->string('organization_type')->nullable()->after('approved_rejected_at');
            }
            
            if (!Schema::hasColumn('organization_applications', 'organization_college')) {
                $table->string('organization_college')->nullable()->after('organization_type');
            }
            
            if (!Schema::hasColumn('organization_applications', 'organization_description')) {
                $table->text('organization_description')->nullable()->after('organization_college');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_name')) {
                $table->string('adviser_name')->nullable()->after('organization_description');
            }
            
            // Leadership positions
            if (!Schema::hasColumn('organization_applications', 'vice_president_name')) {
                $table->string('vice_president_name')->nullable()->after('adviser_name');
            }
            
            if (!Schema::hasColumn('organization_applications', 'secretary_name')) {
                $table->string('secretary_name')->nullable()->after('vice_president_name');
            }
            
            if (!Schema::hasColumn('organization_applications', 'treasurer_name')) {
                $table->string('treasurer_name')->nullable()->after('secretary_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $columnsToRemove = [
                'organization_email',
                'president_email', 
                'email_address',
                'student_id_number',
                'student_id_photo_path',
                'cor_file_path',
                'username',
                'password',
                'applied_at',
                'application_stage',
                'status_timeline',
                'submitted_at',
                'reviewed_at',
                'approved_rejected_at',
                'organization_type',
                'organization_college',
                'organization_description',
                'adviser_name',
                'vice_president_name',
                'secretary_name',
                'treasurer_name'
            ];
            
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('organization_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
