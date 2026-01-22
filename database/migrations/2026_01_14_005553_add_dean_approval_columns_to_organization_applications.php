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
            if (!Schema::hasColumn('organization_applications', 'dean_approval_status')) {
                $table->string('dean_approval_status', 50)->default('pending')->after('sas_approved_by');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_approved_at')) {
                $table->timestamp('dean_approved_at')->nullable()->after('dean_approval_status');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_approved_by')) {
                $table->string('dean_approved_by')->nullable()->after('dean_approved_at');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_notes')) {
                $table->text('dean_notes')->nullable()->after('dean_approved_by');
            }
            if (!Schema::hasColumn('organization_applications', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            if (!Schema::hasColumn('organization_applications', 'rejected_by')) {
                $table->string('rejected_by')->nullable()->after('rejection_reason');
            }
            if (!Schema::hasColumn('organization_applications', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('rejected_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $columns = ['dean_approval_status', 'dean_approved_at', 'dean_approved_by', 'dean_notes', 'rejection_reason', 'rejected_by', 'rejected_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('organization_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
