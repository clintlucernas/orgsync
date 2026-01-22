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
            // Add fields for 3 proposed advisers
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_1_name')) {
                $table->string('proposed_adviser_1_name')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_1_email')) {
                $table->string('proposed_adviser_1_email')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_1_department')) {
                $table->string('proposed_adviser_1_department')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_2_name')) {
                $table->string('proposed_adviser_2_name')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_2_email')) {
                $table->string('proposed_adviser_2_email')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_2_department')) {
                $table->string('proposed_adviser_2_department')->nullable();
            }
            
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_3_name')) {
                $table->string('proposed_adviser_3_name')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_3_email')) {
                $table->string('proposed_adviser_3_email')->nullable();
            }
            if (!Schema::hasColumn('organization_applications', 'proposed_adviser_3_department')) {
                $table->string('proposed_adviser_3_department')->nullable();
            }
            
            // Track which adviser was selected by CD
            if (!Schema::hasColumn('organization_applications', 'selected_adviser_index')) {
                $table->integer('selected_adviser_index')->nullable()->comment('1, 2, or 3 - which adviser was selected');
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
                'proposed_adviser_1_name',
                'proposed_adviser_1_email',
                'proposed_adviser_1_department',
                'proposed_adviser_2_name',
                'proposed_adviser_2_email',
                'proposed_adviser_2_department',
                'proposed_adviser_3_name',
                'proposed_adviser_3_email',
                'proposed_adviser_3_department',
                'selected_adviser_index',
            ]);
        });
    }
};
