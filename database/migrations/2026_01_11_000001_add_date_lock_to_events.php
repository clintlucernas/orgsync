<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds date lock tracking for approved events
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'dates_locked_at')) {
                $table->timestamp('dates_locked_at')->nullable()->after('final_approved_at');
            }
            if (!Schema::hasColumn('events', 'dates_locked')) {
                $table->boolean('dates_locked')->default(false)->after('dates_locked_at');
            }
            if (!Schema::hasColumn('events', 'notification_sent_at')) {
                $table->timestamp('notification_sent_at')->nullable()->after('dates_locked');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'dates_locked_at')) {
                $table->dropColumn('dates_locked_at');
            }
            if (Schema::hasColumn('events', 'dates_locked')) {
                $table->dropColumn('dates_locked');
            }
            if (Schema::hasColumn('events', 'notification_sent_at')) {
                $table->dropColumn('notification_sent_at');
            }
        });
    }
};
