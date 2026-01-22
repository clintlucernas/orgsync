<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the event table for main event records.
     */
    public function up(): void
    {
        if (!Schema::hasTable('event')) {
            Schema::create('event', function (Blueprint $table) {
                $table->string('event_id')->primary();
                $table->string('orgs_id')->nullable();
                $table->string('ev_name')->nullable();
                $table->string('ev_status')->default('PENDING'); // PENDING, ONGOING, COMPLETED, CANCELLED
                $table->text('ev_description')->nullable();
                $table->timestamp('ev_created_at')->nullable();
                $table->timestamp('ev_updated_at')->nullable();
                
                // Indexes
                $table->index('orgs_id');
                $table->index('ev_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};
