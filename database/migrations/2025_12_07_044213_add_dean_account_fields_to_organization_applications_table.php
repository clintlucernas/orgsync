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
            // Add college dean information fields if they don't exist
            if (!Schema::hasColumn('organization_applications', 'dean_name')) {
                $table->string('dean_name')->nullable()->after('adviser_account_created_at');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_email')) {
                $table->string('dean_email')->nullable()->after('dean_name');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_department')) {
                $table->string('dean_department')->nullable()->after('dean_email');
            }
            
            // Add dean account tracking fields
            if (!Schema::hasColumn('organization_applications', 'dean_account_created')) {
                $table->boolean('dean_account_created')->default(false)->after('dean_department');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_username')) {
                $table->string('dean_username')->nullable()->after('dean_account_created');
            }
            if (!Schema::hasColumn('organization_applications', 'dean_account_created_at')) {
                $table->timestamp('dean_account_created_at')->nullable()->after('dean_username');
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
                'dean_name',
                'dean_email',
                'dean_department',
                'dean_account_created',
                'dean_username',
                'dean_account_created_at'
            ]);
        });
    }
};
