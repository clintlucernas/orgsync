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
        Schema::table('users', function (Blueprint $table) {
            // Account status and management fields
            $table->enum('account_status', ['active', 'inactive', 'suspended'])->default('active')->after('user_role');
            $table->string('department')->nullable()->after('account_status');
            $table->json('permissions')->nullable()->after('department');
            
            // Approval tracking fields
            $table->string('approved_by')->nullable()->after('permissions');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->string('created_by')->nullable()->after('approved_at');
            
            // Academic year and system tracking
            $table->string('academic_year', 10)->nullable()->after('created_by');
            $table->timestamp('system_activation_date')->nullable()->after('academic_year');
            $table->timestamp('last_login_at')->nullable()->after('system_activation_date');
            
            // Organization association (for advisers)
            $table->string('organization')->nullable()->after('last_login_at');
            
            // Add indexes for performance
            $table->index('account_status');
            $table->index('user_role');
            $table->index('academic_year');
            $table->index('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['account_status']);
            $table->dropIndex(['user_role']);
            $table->dropIndex(['academic_year']);
            $table->dropIndex(['approved_by']);
            
            // Drop columns
            $table->dropColumn([
                'account_status',
                'department',
                'permissions',
                'approved_by',
                'approved_at',
                'created_by',
                'academic_year',
                'system_activation_date',
                'last_login_at',
                'organization'
            ]);
        });
    }
};
