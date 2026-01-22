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
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('signature_pin');
            }
            if (!Schema::hasColumn('users', 'two_factor_email')) {
                $table->string('two_factor_email')->nullable()->after('two_factor_enabled');
            }
            if (!Schema::hasColumn('users', 'approval_pin')) {
                $table->string('approval_pin')->nullable()->after('two_factor_email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_enabled', 'two_factor_email', 'approval_pin']);
        });
    }
};
