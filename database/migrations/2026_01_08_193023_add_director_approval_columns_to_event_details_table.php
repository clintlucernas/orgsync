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
        if (!Schema::hasTable('event_details')) {
            return;
        }
        
        Schema::table('event_details', function (Blueprint $table) {
            if (!Schema::hasColumn('event_details', 'director_approved_at')) {
                $table->timestamp('director_approved_at')->nullable()->after('ev_updated_at');
            }
            if (!Schema::hasColumn('event_details', 'director_approved_by')) {
                $table->string('director_approved_by', 255)->nullable()->after('director_approved_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('event_details')) {
            return;
        }
        
        Schema::table('event_details', function (Blueprint $table) {
            if (Schema::hasColumn('event_details', 'director_approved_at')) {
                $table->dropColumn('director_approved_at');
            }
            if (Schema::hasColumn('event_details', 'director_approved_by')) {
                $table->dropColumn('director_approved_by');
            }
        });
    }
};
