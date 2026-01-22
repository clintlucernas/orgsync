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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('organization_id', 20)->nullable();
            $table->string('orgs_id', 20)->nullable(); // Links to organization.orgs_id
            $table->string('event_name');
            $table->string('location');
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_sdg_aligned')->default(false);
            $table->json('selected_sdgs')->nullable();
            $table->enum('event_type', ['inside', 'outside']);
            
            // Document paths
            $table->string('letter_of_intent')->nullable();
            $table->string('letter_for_venue')->nullable();
            $table->string('letter_for_participation')->nullable();
            $table->string('outside_event_form')->nullable();
            $table->string('recommending_approval')->nullable();
            $table->json('other_documents')->nullable();
            
            // Approval workflow
            $table->enum('adviser_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('adviser_approved_at')->nullable();
            $table->text('adviser_remarks')->nullable();
            
            $table->enum('sas_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('sas_approved_at')->nullable();
            $table->text('sas_remarks')->nullable();
            
            $table->enum('dean_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('dean_approved_at')->nullable();
            $table->text('dean_remarks')->nullable();
            
            $table->enum('campus_director_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('campus_director_approved_at')->nullable();
            $table->text('campus_director_remarks')->nullable();
            
            $table->enum('overall_status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->timestamp('final_approved_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
