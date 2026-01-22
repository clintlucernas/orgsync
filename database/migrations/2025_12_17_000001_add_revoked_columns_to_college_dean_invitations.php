<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('college_dean_invitations', function (Blueprint $table) {
            // Add 'revoked' to the status enum - we need to recreate the column
            // First, let's add the revoked_by and revoked_at columns
            if (!Schema::hasColumn('college_dean_invitations', 'revoked_by')) {
                $table->string('revoked_by')->nullable()->after('accepted_at');
            }
            if (!Schema::hasColumn('college_dean_invitations', 'revoked_at')) {
                $table->timestamp('revoked_at')->nullable()->after('revoked_by');
            }
        });

        // Update the status enum to include 'revoked'
        DB::statement("ALTER TABLE college_dean_invitations MODIFY COLUMN status ENUM('pending', 'accepted', 'expired', 'revoked') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('college_dean_invitations', function (Blueprint $table) {
            if (Schema::hasColumn('college_dean_invitations', 'revoked_by')) {
                $table->dropColumn('revoked_by');
            }
            if (Schema::hasColumn('college_dean_invitations', 'revoked_at')) {
                $table->dropColumn('revoked_at');
            }
        });

        // Revert the status enum
        DB::statement("ALTER TABLE college_dean_invitations MODIFY COLUMN status ENUM('pending', 'accepted', 'expired') DEFAULT 'pending'");
    }
};
