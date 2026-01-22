<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds columns to support the event signatory routing system
     */
    public function up(): void
    {
        // Add columns to event_signatures table if the table exists
        if (Schema::hasTable('event_signatures')) {
            Schema::table('event_signatures', function (Blueprint $table) {
                if (!Schema::hasColumn('event_signatures', 'signatory_user_id')) {
                    $table->string('signatory_user_id', 50)->nullable()->after('signatory_role');
                }
                if (!Schema::hasColumn('event_signatures', 'signatory_name')) {
                    $table->string('signatory_name', 255)->nullable()->after('signatory_user_id');
                }
                if (!Schema::hasColumn('event_signatures', 'signing_order')) {
                    $table->tinyInteger('signing_order')->default(0)->after('signature_image_path');
                }
                if (!Schema::hasColumn('event_signatures', 'comments')) {
                    $table->text('comments')->nullable()->after('signing_order');
                }
            });
        }

        // Add signed_file_path to event_documents if the table exists
        if (Schema::hasTable('event_documents')) {
            Schema::table('event_documents', function (Blueprint $table) {
                if (!Schema::hasColumn('event_documents', 'watermarked_path')) {
                    $table->string('watermarked_path', 500)->nullable()->after('file_path');
                }
            });
        }

        // Add approval tracking columns to event table if the table exists
        if (Schema::hasTable('event')) {
            Schema::table('event', function (Blueprint $table) {
                // SAS approval fields
                if (!Schema::hasColumn('event', 'sas_approved_by')) {
                    $table->string('sas_approved_by', 50)->nullable()->after('orgs_id');
                }
                if (!Schema::hasColumn('event', 'sas_approved_at')) {
                    $table->timestamp('sas_approved_at')->nullable()->after('sas_approved_by');
                }
                
                // Adviser approval fields
                if (!Schema::hasColumn('event', 'adviser_approved_by')) {
                    $table->string('adviser_approved_by', 50)->nullable()->after('sas_approved_at');
                }
                if (!Schema::hasColumn('event', 'adviser_approved_at')) {
                    $table->timestamp('adviser_approved_at')->nullable()->after('adviser_approved_by');
                }
                
                // Dean approval fields
                if (!Schema::hasColumn('event', 'dean_approved_by')) {
                    $table->string('dean_approved_by', 50)->nullable()->after('adviser_approved_at');
                }
                if (!Schema::hasColumn('event', 'dean_approved_at')) {
                    $table->timestamp('dean_approved_at')->nullable()->after('dean_approved_by');
                }
                
                // Campus Director approval fields
                if (!Schema::hasColumn('event', 'cd_approved_by')) {
                    $table->string('cd_approved_by', 50)->nullable()->after('dean_approved_at');
                }
                if (!Schema::hasColumn('event', 'cd_approved_at')) {
                    $table->timestamp('cd_approved_at')->nullable()->after('cd_approved_by');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('event_signatures')) {
            Schema::table('event_signatures', function (Blueprint $table) {
                $columns = ['signatory_user_id', 'signatory_name', 'signing_order', 'comments'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('event_signatures', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('event_documents')) {
            Schema::table('event_documents', function (Blueprint $table) {
                if (Schema::hasColumn('event_documents', 'watermarked_path')) {
                    $table->dropColumn('watermarked_path');
                }
            });
        }

        if (Schema::hasTable('event')) {
            Schema::table('event', function (Blueprint $table) {
                $columns = [
                    'sas_approved_by', 'sas_approved_at',
                    'adviser_approved_by', 'adviser_approved_at',
                    'dean_approved_by', 'dean_approved_at',
                    'cd_approved_by', 'cd_approved_at'
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('event', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
