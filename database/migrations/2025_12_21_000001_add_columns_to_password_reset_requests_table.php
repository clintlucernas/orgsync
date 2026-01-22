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
        // Skip if table doesn't exist
        if (!Schema::hasTable('password_reset_requests')) {
            return;
        }
        
        Schema::table('password_reset_requests', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('password_reset_requests', 'email')) {
                $table->string('email')->nullable()->after('username');
            }
            if (!Schema::hasColumn('password_reset_requests', 'organization_name')) {
                $table->string('organization_name')->nullable()->after('email');
            }
            if (!Schema::hasColumn('password_reset_requests', 'request_type')) {
                $table->enum('request_type', ['password_reset', 'account_reactivation'])->default('password_reset')->after('organization_name');
            }
            if (!Schema::hasColumn('password_reset_requests', 'reason')) {
                $table->text('reason')->nullable()->after('request_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_reset_requests', function (Blueprint $table) {
            $table->dropColumn(['email', 'organization_name', 'request_type', 'reason']);
        });
    }
};
