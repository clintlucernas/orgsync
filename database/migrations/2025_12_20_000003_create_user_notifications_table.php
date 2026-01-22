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
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('user_id', 50); // Flexible user ID
            $table->string('user_type', 20)->default('student'); // student, sas_staff, adviser, dean, director
            $table->unsignedBigInteger('announcement_id');
            $table->string('notification_type', 50)->default('announcement');
            $table->string('title', 255);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
            $table->json('metadata')->nullable(); // Additional data
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['user_id', 'user_type']);
            $table->index(['is_read', 'created_at']);
            $table->index(['notification_type', 'priority']);
            $table->index('announcement_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
