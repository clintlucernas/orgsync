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
            // Core legacy fields that shouldn't block minimal account creation
            $table->string('abbreviation')->nullable()->change();
            $table->string('president_name')->nullable()->change();
            $table->string('degree_program')->nullable()->change();
            $table->string('year_level')->nullable()->change();
            $table->string('contact_number')->nullable()->change();
            $table->string('president_email')->nullable()->change(); // renamed from 'email' in a prior migration
            
            // Fields added later that are not needed at account-creation time
            $table->string('username')->nullable()->change();
            $table->string('email_address')->nullable()->change();
            $table->string('student_id_number')->nullable()->change();

            // Ensure file paths are nullable (defensive, some already changed)
            $table->string('logo_path')->nullable()->change();
            $table->string('student_id_path')->nullable()->change();
            $table->string('cor_file_path')->nullable()->change();
            $table->string('constitution_bylaws_path')->nullable()->change();
            $table->string('officers_list_path')->nullable()->change();
            $table->string('members_list_path')->nullable()->change();
            $table->string('activity_plan_path')->nullable()->change();
            $table->string('endorsement_letter_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            // Revert to NOT NULL where it was originally required
            $table->string('abbreviation')->nullable(false)->change();
            $table->string('president_name')->nullable(false)->change();
            $table->string('degree_program')->nullable(false)->change();
            $table->string('year_level')->nullable(false)->change();
            $table->string('contact_number')->nullable(false)->change();
            $table->string('president_email')->nullable(false)->change();

            $table->string('username')->nullable(false)->change();
            $table->string('email_address')->nullable(false)->change();
            $table->string('student_id_number')->nullable(false)->change();

            $table->string('logo_path')->nullable(false)->change();
            $table->string('student_id_path')->nullable(false)->change();
            $table->string('cor_file_path')->nullable(false)->change();
            $table->string('constitution_bylaws_path')->nullable(false)->change();
            $table->string('officers_list_path')->nullable(false)->change();
            $table->string('members_list_path')->nullable(false)->change();
            $table->string('activity_plan_path')->nullable(false)->change();
            $table->string('endorsement_letter_path')->nullable(false)->change();
        });
    }
};
