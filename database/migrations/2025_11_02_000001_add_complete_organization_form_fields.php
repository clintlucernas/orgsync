<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add missing organization application fields to ensure all form data is captured
     */
    public function up(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            // Add brief_description field (separate from organization_description)
            if (!Schema::hasColumn('organization_applications', 'brief_description')) {
                $table->text('brief_description')->nullable()->after('organization_description');
            }
            
            // Add college_affiliate field for departmental organizations
            if (!Schema::hasColumn('organization_applications', 'college_affiliate')) {
                $table->string('college_affiliate')->nullable()->after('organization_type');
            }
            
            // Add abbreviation field if it doesn't exist  
            if (!Schema::hasColumn('organization_applications', 'abbreviation')) {
                $table->string('abbreviation', 50)->nullable()->after('organization_name');
            }
            
            // Add organization_college field if it doesn't exist (might be duplicate of college_affiliate)
            if (!Schema::hasColumn('organization_applications', 'organization_college')) {
                $table->string('organization_college')->nullable()->after('college_affiliate');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $columns = ['brief_description', 'college_affiliate', 'abbreviation', 'organization_college'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('organization_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};