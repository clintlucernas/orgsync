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
            // Add detailed status tracking fields
            $table->string('application_stage', 50)->default('submitted')->after('status');
            $table->json('status_timeline')->nullable()->after('application_stage');
            $table->timestamp('submitted_at')->nullable()->after('status_timeline');
            $table->timestamp('reviewed_at')->nullable()->after('submitted_at');
            $table->timestamp('approved_rejected_at')->nullable()->after('reviewed_at');
            $table->text('admin_notes')->nullable()->after('approved_rejected_at');
            $table->string('reviewed_by')->nullable()->after('admin_notes');
            
            // Add rejection reason field if it doesn't exist
            $table->text('rejection_reason')->nullable()->after('reviewed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->dropColumn([
                'application_stage',
                'status_timeline',
                'submitted_at',
                'reviewed_at',
                'approved_rejected_at',
                'admin_notes',
                'reviewed_by',
                'rejection_reason'
            ]);
        });
    }
};