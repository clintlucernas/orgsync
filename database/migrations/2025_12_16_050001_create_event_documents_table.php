<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if event_documents table already exists
        if (Schema::hasTable('event_documents')) {
            return;
        }
        
        // Skip if events table doesn't exist
        if (!Schema::hasTable('events')) {
            return;
        }
        
        Schema::create('event_documents', function (Blueprint $table) {
            $table->id();
            $table->string('event_id', 20)->nullable();
            $table->unsignedBigInteger('events_id')->nullable(); // Link to events.id for old structure
            $table->enum('document_type', [
                'letter_of_intent',
                'program_flow',
                'outside_event_form',
                'adviser_letter',
                'participants_list',
                'director_letter',
                'other'
            ]);
            $table->string('document_name');
            $table->string('file_path');
            $table->string('original_filename');
            $table->integer('file_size')->nullable();
            $table->boolean('requires_signature')->default(false);
            $table->boolean('signature_completed')->default(false);
            $table->string('signed_file_path')->nullable(); // Path to fully signed document
            $table->timestamps();

            // Add foreign key based on the events table structure
            if (Schema::hasColumn('events', 'event_id')) {
                $table->foreign('event_id')->references('event_id')->on('events')->onDelete('cascade');
            } else {
                $table->foreign('events_id')->references('id')->on('events')->onDelete('cascade');
            }
            $table->index(['event_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_documents');
    }
};
