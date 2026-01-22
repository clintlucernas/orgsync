<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds college_dean_id foreign key to colleges table for linking deans to their colleges
     */
    public function up(): void
    {
        Schema::table('colleges', function (Blueprint $table) {
            // Add college_dean_id column if it doesn't exist
            if (!Schema::hasColumn('colleges', 'college_dean_id')) {
                $table->string('college_dean_id', 20)->nullable()->after('dean_user_id');
                
                // Add foreign key constraint to users table
                $table->foreign('college_dean_id')
                    ->references('user_id')
                    ->on('users')
                    ->onDelete('set null');
            }
        });
        
        // Note: college_id is already in organization_details table
        // Organizations are linked to colleges via organization_details.college_id or orgs_type (college code)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colleges', function (Blueprint $table) {
            if (Schema::hasColumn('colleges', 'college_dean_id')) {
                $table->dropForeign(['college_dean_id']);
                $table->dropColumn('college_dean_id');
            }
        });
    }
};
