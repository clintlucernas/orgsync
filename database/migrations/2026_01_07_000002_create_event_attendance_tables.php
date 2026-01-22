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
        // Event Attendees Table
        if (!Schema::hasTable('event_attendees')) {
            Schema::create('event_attendees', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 20);
                $table->string('attendee_type', 20)->default('guest'); // member, guest
                $table->string('full_name', 255);
                $table->string('email', 255)->nullable();
                $table->string('contact_number', 50)->nullable();
                $table->string('student_id', 50)->nullable(); // For members
                $table->string('organization_name', 255)->nullable(); // For external guests
                $table->string('affiliation', 255)->nullable(); // School/Company
                $table->timestamp('checked_in_at')->nullable();
                $table->string('qr_token', 100)->unique(); // Unique token for QR verification
                $table->timestamps();
                
                $table->index('event_id');
                $table->index('attendee_type');
                $table->index('qr_token');
            });
        }

        // Event Ratings Table
        if (!Schema::hasTable('event_ratings')) {
            Schema::create('event_ratings', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 20);
                $table->unsignedBigInteger('attendee_id');
                $table->tinyInteger('rating')->unsigned(); // 1-5 stars
                $table->text('feedback')->nullable();
                $table->timestamps();
                
                $table->index('event_id');
                $table->foreign('attendee_id')->references('id')->on('event_attendees')->onDelete('cascade');
            });
        }

        // Event Finance Reports Table
        if (!Schema::hasTable('event_finance_reports')) {
            Schema::create('event_finance_reports', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 20)->unique();
                $table->string('orgs_id', 20);
                $table->decimal('total_budget', 12, 2)->default(0);
                $table->decimal('total_expenses', 12, 2)->default(0);
                $table->decimal('total_income', 12, 2)->default(0);
                $table->decimal('net_amount', 12, 2)->default(0);
                $table->json('expense_breakdown')->nullable(); // JSON array of expenses
                $table->json('income_breakdown')->nullable(); // JSON array of income sources
                $table->text('notes')->nullable();
                $table->string('supporting_document', 500)->nullable();
                $table->enum('status', ['pending', 'submitted', 'approved', 'rejected', 'delayed'])->default('pending');
                $table->timestamp('deadline_at')->nullable(); // 2 days after event end
                $table->timestamp('submitted_at')->nullable();
                $table->string('reviewed_by', 100)->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('admin_remarks')->nullable();
                $table->timestamps();
                
                $table->index('orgs_id');
                $table->index('status');
            });
        }

        // Add finance tracking columns to event_details if not exists
        if (Schema::hasTable('event_details')) {
            if (!Schema::hasColumn('event_details', 'finance_report_status')) {
                Schema::table('event_details', function (Blueprint $table) {
                    $table->enum('finance_report_status', ['not_required', 'pending', 'submitted', 'approved', 'rejected', 'delayed'])->default('not_required')->after('ev_status');
                    $table->timestamp('finance_report_deadline')->nullable()->after('finance_report_status');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_ratings');
        Schema::dropIfExists('event_attendees');
        Schema::dropIfExists('event_finance_reports');
        
        if (Schema::hasTable('event_details')) {
            Schema::table('event_details', function (Blueprint $table) {
                $table->dropColumn(['finance_report_status', 'finance_report_deadline']);
            });
        }
    }
};
