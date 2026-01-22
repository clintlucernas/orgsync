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
        if (!Schema::hasTable('concern_requests')) {
            Schema::create('concern_requests', function (Blueprint $table) {
                $table->id();
                $table->string('request_id', 20)->unique();
                $table->string('orgs_id', 20);
                $table->string('organization_name', 255);
                $table->enum('concern_type', ['officer_change', 'adviser_change', 'other']);
                
                // For officer change requests
                $table->enum('request_type', ['add', 'remove', 'update'])->nullable();
                $table->string('officer_name', 255)->nullable();
                $table->string('officer_position', 100)->nullable();
                $table->string('officer_student_id', 50)->nullable();
                $table->string('officer_email', 255)->nullable();
                $table->string('officer_contact', 50)->nullable();
                $table->string('officer_program', 100)->nullable();
                
                // For adviser change requests
                $table->string('current_adviser_name', 255)->nullable();
                $table->string('new_adviser_name', 255)->nullable();
                $table->string('new_adviser_email', 255)->nullable();
                $table->string('new_adviser_department', 100)->nullable();
                $table->string('new_adviser_contact', 50)->nullable();
                
                // Common fields
                $table->text('reason');
                $table->string('supporting_document', 500)->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected', 'in_review'])->default('pending');
                $table->text('admin_remarks')->nullable();
                $table->string('reviewed_by', 100)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                
                $table->index('orgs_id');
                $table->index('concern_type');
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concern_requests');
    }
};
