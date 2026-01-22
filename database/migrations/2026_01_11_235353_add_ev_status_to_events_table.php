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
        Schema::table('events', function (Blueprint $table) {
            $table->enum('ev_status', ['Pending', 'Ongoing', 'Completed', 'Cancelled'])
                  ->default('Pending')
                  ->after('overall_status');
            $table->index('ev_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['ev_status']);
            $table->dropColumn('ev_status');
        });
    }
};
