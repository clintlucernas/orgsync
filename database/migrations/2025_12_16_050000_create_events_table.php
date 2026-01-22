<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if events table already exists (created by earlier migration)
        if (Schema::hasTable('events')) {
            return;
        }
        
        Schema::create('events', function (Blueprint $table) {
            $table->string('event_id', 20)->primary();
            $table->integer('seq_id')->unique();
            $table->string('orgs_id', 20);
            $table->string('event_name');
            $table->enum('event_type', ['inside', 'outside']);
            $table->string('venue_location');
            $table->text('short_description');
            $table->enum('department_type', ['departmental', 'general'])->nullable();
            $table->date('date_started');
            $table->date('date_ended');
            $table->boolean('is_sdg_aligned')->default(false);
            $table->json('sdg_icons')->nullable(); // Store selected SDG icon numbers
            $table->enum('status', ['draft', 'submitted', 'sas_review', 'adviser_review', 'dean_review', 'director_review', 'approved', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('orgs_id')->references('orgs_id')->on('organization')->onDelete('cascade');
            $table->index('status');
            $table->index('event_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
