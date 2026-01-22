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
            // Add missing fields that may not exist
            if (!Schema::hasColumn('organization_applications', 'organization_type')) {
                $table->string('organization_type')->default('student_organization')->after('abbreviation');
            }
            
            if (!Schema::hasColumn('organization_applications', 'organization_description')) {
                $table->text('organization_description')->nullable()->after('organization_type');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_name')) {
                $table->string('adviser_name')->nullable()->after('organization_description');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_email')) {
                $table->string('adviser_email')->nullable()->after('adviser_name');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_department')) {
                $table->string('adviser_department')->nullable()->after('adviser_email');
            }
            
            if (!Schema::hasColumn('organization_applications', 'facebook_account')) {
                $table->string('facebook_account')->nullable()->after('email_address');
            }
            
            if (!Schema::hasColumn('organization_applications', 'president_email')) {
                $table->string('president_email')->nullable()->after('president_name');
            }
            
            if (!Schema::hasColumn('organization_applications', 'application_stage')) {
                $table->string('application_stage')->default('submitted')->after('status');
            }
            
            if (!Schema::hasColumn('organization_applications', 'status_timeline')) {
                $table->json('status_timeline')->nullable()->after('application_stage');
            }
            
            // Document paths - ensure they exist
            if (!Schema::hasColumn('organization_applications', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('organization_name');
            }
            
            if (!Schema::hasColumn('organization_applications', 'student_id_photo_path')) {
                $table->string('student_id_photo_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'cor_file_path')) {
                $table->string('cor_file_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'constitution_bylaws_path')) {
                $table->string('constitution_bylaws_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'officers_list_path')) {
                $table->string('officers_list_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'members_list_path')) {
                $table->string('members_list_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'activity_plan_path')) {
                $table->string('activity_plan_path')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'endorsement_letter_path')) {
                $table->string('endorsement_letter_path')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $columns = [
                'organization_type', 'organization_description', 'adviser_name', 
                'adviser_email', 'adviser_department', 'facebook_account', 
                'president_email', 'application_stage', 'status_timeline',
                'logo_path', 'student_id_photo_path', 'cor_file_path',
                'constitution_bylaws_path', 'officers_list_path', 'members_list_path',
                'activity_plan_path', 'endorsement_letter_path'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('organization_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
