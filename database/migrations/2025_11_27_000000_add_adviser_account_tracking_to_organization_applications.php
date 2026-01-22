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
            // Add adviser account tracking columns if they don't exist
            if (!Schema::hasColumn('organization_applications', 'adviser_account_created')) {
                $table->boolean('adviser_account_created')->default(false)->after('status');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_username')) {
                $table->string('adviser_username')->nullable()->after('adviser_account_created');
            }
            
            if (!Schema::hasColumn('organization_applications', 'adviser_account_created_at')) {
                $table->timestamp('adviser_account_created_at')->nullable()->after('adviser_username');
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
                'adviser_account_created',
                'adviser_username',
                'adviser_account_created_at'
            ]);
        });
    }
};
