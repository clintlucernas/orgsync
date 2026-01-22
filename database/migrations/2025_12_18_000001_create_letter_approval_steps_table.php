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
        Schema::create('letter_approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_request_id')->constrained('org_letters', 'document_id')->onDelete('cascade');
            $table->integer('step_order'); // 1, 2, 3, 4... - order of approval
            $table->string('approver_role'); // 'student', 'adviser', 'college_dean', 'dean_cot', 'sas', 'campus_director'
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('approved_by', 20)->nullable(); // user_id from users table
            $table->text('comments')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('approved_by')->references('user_id')->on('users')->onDelete('set null');
            
            // Indexes for better query performance
            $table->index(['letter_request_id', 'step_order']);
            $table->index(['approver_role', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_approval_steps');
    }
};
