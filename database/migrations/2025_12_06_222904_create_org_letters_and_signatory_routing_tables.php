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
        // Table for tracking organization documents/letters
        Schema::create('org_letters', function (Blueprint $table) {
            $table->id('document_id');
            $table->string('organization_id'); // Links to organization_applications.id
            $table->foreignId('event_id')->nullable()->constrained('events')->onDelete('cascade'); // NULL for non-event documents
            $table->string('document_type'); // e.g., 'Letter of Intent', 'Letter for Venue', etc.
            $table->string('document_category')->default('event'); // 'event', 'request', 'application', etc.
            $table->string('original_file_path'); // Path to original unsigned document
            $table->string('signed_file_path')->nullable(); // Path to signed document from Python API
            $table->enum('status', ['pending', 'in_progress', 'completed', 'rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamp('doc_created_at')->nullable();
            $table->timestamp('doc_signed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('organization_id')->references('id')->on('organization_applications')->onDelete('cascade');
        });

        // Table for tracking signature routing workflow
        Schema::create('signatory_routing', function (Blueprint $table) {
            $table->id('routing_id');
            $table->foreignId('document_id')->constrained('org_letters', 'document_id')->onDelete('cascade');
            $table->string('signatory_role'); // 'Adviser', 'SAS Staff', 'College Dean', 'Campus Director'
            $table->string('signatory_user_id', 20)->nullable(); // Links to users.user_id
            $table->integer('sequence_order'); // Order in which signatures must be collected
            $table->enum('status', ['waiting', 'pending', 'approved', 'rejected'])->default('waiting');
            $table->text('remarks')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->string('signature_hash')->nullable(); // Hash of signature from Python API
            $table->string('ip_address')->nullable();
            $table->timestamps();
            
            $table->foreign('signatory_user_id')->references('user_id')->on('users')->onDelete('set null');
            $table->index(['document_id', 'sequence_order']);
            $table->index(['signatory_user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signatory_routing');
        Schema::dropIfExists('org_letters');
    }
};
