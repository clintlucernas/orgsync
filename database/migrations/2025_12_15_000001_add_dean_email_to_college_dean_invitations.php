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
        Schema::table('college_dean_invitations', function (Blueprint $table) {
            $table->string('dean_email')->after('college')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('college_dean_invitations', function (Blueprint $table) {
            $table->dropColumn('dean_email');
        });
    }
};
