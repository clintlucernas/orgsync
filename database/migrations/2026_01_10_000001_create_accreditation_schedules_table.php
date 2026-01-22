<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the accreditation_schedules table for managing
     * accreditation portal open/closed periods.
     */
    public function up(): void
    {
        Schema::create('accreditation_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year'); // e.g., "2025-2026"
            $table->string('semester'); // "1st Semester", "2nd Semester", "Summer"
            $table->string('term_name'); // e.g., "1st Semester AY 2025-2026"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false);
            $table->boolean('allow_new_applications')->default(true);
            $table->boolean('allow_resubmissions')->default(true);
            $table->text('description')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
            
            // Index for performance
            $table->index(['is_active', 'start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accreditation_schedules');
    }
};
