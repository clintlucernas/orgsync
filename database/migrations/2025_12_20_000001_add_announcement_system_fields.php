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
        // Add new columns to announcements table if they don't exist
        Schema::table('announcements', function (Blueprint $table) {
            if (!Schema::hasColumn('announcements', 'message')) {
                $table->text('message')->nullable()->after('content');
            }
            if (!Schema::hasColumn('announcements', 'is_emergency')) {
                $table->boolean('is_emergency')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('announcements', 'is_archived')) {
                $table->boolean('is_archived')->default(false)->after('is_emergency');
            }
            if (!Schema::hasColumn('announcements', 'visibility_settings')) {
                $table->json('visibility_settings')->nullable()->after('is_archived');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('announcements', 'message')) {
                $columns[] = 'message';
            }
            if (Schema::hasColumn('announcements', 'is_emergency')) {
                $columns[] = 'is_emergency';
            }
            if (Schema::hasColumn('announcements', 'is_archived')) {
                $columns[] = 'is_archived';
            }
            if (Schema::hasColumn('announcements', 'visibility_settings')) {
                $columns[] = 'visibility_settings';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
