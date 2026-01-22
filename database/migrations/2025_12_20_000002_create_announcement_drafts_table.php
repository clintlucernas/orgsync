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
        Schema::create('announcement_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_emergency')->default(false);
            $table->string('created_by', 100)->default('SAS Admin');
            $table->string('target_audience')->default('all'); // all, students, organizations, sas_staff
            $table->timestamp('scheduled_at')->nullable(); // When to publish
            $table->timestamp('expires_at')->nullable();
            $table->json('metadata')->nullable(); // Store additional draft info
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['created_by', 'created_at']);
            $table->index('scheduled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcement_drafts');
    }
};
