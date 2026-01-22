<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if event_signatures table already exists
        if (Schema::hasTable('event_signatures')) {
            return;
        }
        
        // Skip if event_documents table doesn't exist (dependency not met)
        if (!Schema::hasTable('event_documents')) {
            return;
        }
        
        Schema::create('event_signatures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_document_id');
            $table->string('event_id', 20)->nullable();
            $table->unsignedBigInteger('events_id')->nullable(); // Link to events.id for old structure
            $table->enum('signatory_role', ['adviser', 'college_dean', 'campus_director', 'sas']);
            $table->string('signatory_user_id', 20)->nullable();
            $table->string('signatory_name');
            $table->string('signatory_email')->nullable();
            $table->enum('signature_status', ['pending', 'signed', 'declined'])->default('pending');
            $table->text('signature_data')->nullable(); // Digital signature data from API
            $table->string('signature_image_path')->nullable(); // Path to signature image
            $table->integer('signing_order')->default(0);
            $table->text('comments')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();

            $table->foreign('event_document_id')->references('id')->on('event_documents')->onDelete('cascade');
            
            // Add foreign key based on the events table structure
            if (Schema::hasTable('events')) {
                if (Schema::hasColumn('events', 'event_id')) {
                    $table->foreign('event_id')->references('event_id')->on('events')->onDelete('cascade');
                } else {
                    $table->foreign('events_id')->references('id')->on('events')->onDelete('cascade');
                }
            }
            $table->index(['event_id', 'signatory_role', 'signature_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_signatures');
    }
};
