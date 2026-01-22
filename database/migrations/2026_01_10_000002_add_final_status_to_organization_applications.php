<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds final_status and final_approved_at columns to organization_applications
     * for tracking final approval status.
     */
    public function up(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_applications', 'final_status')) {
                $table->string('final_status')->nullable()->default('pending')->after('status');
            }
            if (!Schema::hasColumn('organization_applications', 'final_approved_at')) {
                $table->timestamp('final_approved_at')->nullable()->after('final_status');
            }
            if (!Schema::hasColumn('organization_applications', 'orgsync_organization_id')) {
                $table->string('orgsync_organization_id')->nullable()->after('final_approved_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->dropColumn(['final_status', 'final_approved_at', 'orgsync_organization_id']);
        });
    }
};
