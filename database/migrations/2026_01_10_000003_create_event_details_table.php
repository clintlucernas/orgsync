<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the event_details table for detailed event information.
     */
    public function up(): void
    {
        if (!Schema::hasTable('event_details')) {
            Schema::create('event_details', function (Blueprint $table) {
                $table->string('event_det_id')->primary();
                $table->string('event_id')->nullable();
                $table->string('orgs_id')->nullable();
                $table->string('ev_name');
                $table->string('ev_loc')->nullable();
                $table->string('ev_type')->nullable()->default('inside'); // 'inside' or 'outside'
                $table->text('ev_desc')->nullable();
                $table->string('ev_status')->default('PENDING'); // PENDING, ONGOING, COMPLETED, CANCELLED
                $table->date('ev_start_date')->nullable();
                $table->date('ev_end_date')->nullable();
                $table->time('ev_start_time')->nullable();
                $table->time('ev_end_time')->nullable();
                $table->string('ev_venue')->nullable();
                $table->integer('ev_expected_participants')->nullable();
                $table->decimal('ev_budget', 12, 2)->nullable();
                $table->text('ev_pdfs')->nullable(); // JSON for PDF documents
                $table->string('finance_report_status')->nullable()->default('not_required');
                $table->timestamp('finance_report_submitted_at')->nullable();
                $table->timestamp('director_approved_at')->nullable();
                $table->string('director_approved_by')->nullable();
                $table->timestamp('ev_created_at')->nullable();
                $table->timestamp('ev_updated_at')->nullable();
                
                // Indexes
                $table->index('event_id');
                $table->index('orgs_id');
                $table->index('ev_status');
                $table->index('ev_start_date');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_details');
    }
};
