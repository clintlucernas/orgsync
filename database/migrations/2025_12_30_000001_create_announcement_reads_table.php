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
        Schema::create('announcement_reads', function (Blueprint $table) {
            $table->id();
            $table->string('announcement_id', 50); // Can be ANN_ID or other ID formats
            $table->string('user_id', 100); // Flexible user ID (session ID, student number, etc.)
            $table->timestamp('read_at')->useCurrent();
            $table->timestamps();
            
            // Unique constraint to prevent duplicate reads
            $table->unique(['announcement_id', 'user_id']);
            
            // Indexes for performance
            $table->index('announcement_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcement_reads');
    }
};
