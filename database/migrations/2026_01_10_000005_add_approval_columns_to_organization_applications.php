<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds SAS and CD approval status columns to organization_applications table.
     */
    public function up(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_applications', 'sas_approval_status')) {
                $table->string('sas_approval_status')->nullable()->default('pending')->after('status');
            }
            if (!Schema::hasColumn('organization_applications', 'sas_approval_notes')) {
                $table->text('sas_approval_notes')->nullable()->after('sas_approval_status');
            }
            if (!Schema::hasColumn('organization_applications', 'sas_approved_at')) {
                $table->timestamp('sas_approved_at')->nullable()->after('sas_approval_notes');
            }
            if (!Schema::hasColumn('organization_applications', 'sas_approved_by')) {
                $table->string('sas_approved_by')->nullable()->after('sas_approved_at');
            }
            if (!Schema::hasColumn('organization_applications', 'cd_approval_status')) {
                $table->string('cd_approval_status')->nullable()->default('pending')->after('sas_approved_by');
            }
            if (!Schema::hasColumn('organization_applications', 'cd_approval_notes')) {
                $table->text('cd_approval_notes')->nullable()->after('cd_approval_status');
            }
            if (!Schema::hasColumn('organization_applications', 'cd_approved_at')) {
                $table->timestamp('cd_approved_at')->nullable()->after('cd_approval_notes');
            }
            if (!Schema::hasColumn('organization_applications', 'cd_approved_by')) {
                $table->string('cd_approved_by')->nullable()->after('cd_approved_at');
            }
            if (!Schema::hasColumn('organization_applications', 'priority')) {
                $table->string('priority')->nullable()->default('normal')->after('cd_approved_by');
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
                'sas_approval_status', 'sas_approval_notes', 'sas_approved_at', 'sas_approved_by',
                'cd_approval_status', 'cd_approval_notes', 'cd_approved_at', 'cd_approved_by',
                'priority'
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('organization_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
