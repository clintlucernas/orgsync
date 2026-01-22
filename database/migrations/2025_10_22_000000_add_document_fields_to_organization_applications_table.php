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
            // Add the new document fields to match the accreditation portal (with checks)
            if (!Schema::hasColumn('organization_applications', 'constitution_bylaws_path')) {
                $table->string('constitution_bylaws_path')->nullable()->after('cor_file_path');
            }
            if (!Schema::hasColumn('organization_applications', 'officers_list_path')) {
                $table->string('officers_list_path')->nullable()->after('constitution_bylaws_path');
            }
            if (!Schema::hasColumn('organization_applications', 'members_list_path')) {
                $table->string('members_list_path')->nullable()->after('officers_list_path');
            }
            if (!Schema::hasColumn('organization_applications', 'activity_plan_path')) {
                $table->string('activity_plan_path')->nullable()->after('members_list_path');
            }
            if (!Schema::hasColumn('organization_applications', 'endorsement_letter_path')) {
                $table->string('endorsement_letter_path')->nullable()->after('activity_plan_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->dropColumn([
                'constitution_bylaws_path',
                'officers_list_path', 
                'members_list_path',
                'activity_plan_path',
                'endorsement_letter_path'
            ]);
        });
    }
};