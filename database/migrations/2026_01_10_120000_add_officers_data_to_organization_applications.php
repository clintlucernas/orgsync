<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds columns to store:
     * - officers_data: JSON data containing all officers with their COR file paths and signatures
     * - president_cor_file_path: Separate column for president's COR file path for easy access
     */
    public function up(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            // Store all officers data as JSON (includes name, position, student_id, cor_file_path, signature_path)
            if (!Schema::hasColumn('organization_applications', 'officers_data')) {
                $table->json('officers_data')->nullable()->after('treasurer_name');
            }
            
            // Store president's COR file path separately for easy access
            if (!Schema::hasColumn('organization_applications', 'president_cor_file_path')) {
                $table->string('president_cor_file_path')->nullable()->after('cor_file_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            if (Schema::hasColumn('organization_applications', 'officers_data')) {
                $table->dropColumn('officers_data');
            }
            if (Schema::hasColumn('organization_applications', 'president_cor_file_path')) {
                $table->dropColumn('president_cor_file_path');
            }
        });
    }
};
