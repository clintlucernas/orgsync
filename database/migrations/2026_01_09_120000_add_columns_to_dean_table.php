<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds necessary columns to the dean table for managing college deans and affiliated organizations
     */
    public function up(): void
    {
        Schema::table('dean', function (Blueprint $table) {
            // Dean identification
            if (!Schema::hasColumn('dean', 'dean_id')) {
                $table->string('dean_id', 20)->nullable()->after('id');
            }
            
            // User reference (links to users table)
            if (!Schema::hasColumn('dean', 'user_id')) {
                $table->string('user_id', 20)->nullable()->after('dean_id');
            }
            
            // Dean personal info
            if (!Schema::hasColumn('dean', 'dean_name')) {
                $table->string('dean_name', 255)->nullable()->after('user_id');
            }
            
            if (!Schema::hasColumn('dean', 'dean_email')) {
                $table->string('dean_email', 255)->nullable()->after('dean_name');
            }
            
            if (!Schema::hasColumn('dean', 'dean_contact')) {
                $table->string('dean_contact', 50)->nullable()->after('dean_email');
            }
            
            // College information
            if (!Schema::hasColumn('dean', 'college_id')) {
                $table->unsignedTinyInteger('college_id')->nullable()->after('dean_contact');
            }
            
            if (!Schema::hasColumn('dean', 'college_code')) {
                $table->string('college_code', 20)->nullable()->after('college_id');
            }
            
            if (!Schema::hasColumn('dean', 'college_name')) {
                $table->string('college_name', 255)->nullable()->after('college_code');
            }
            
            // Department for matching organizations
            if (!Schema::hasColumn('dean', 'department')) {
                $table->string('department', 100)->nullable()->after('college_name');
            }
            
            // Status
            if (!Schema::hasColumn('dean', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('department');
            }
            
            // Appointment dates
            if (!Schema::hasColumn('dean', 'appointed_at')) {
                $table->timestamp('appointed_at')->nullable()->after('is_active');
            }
            
            if (!Schema::hasColumn('dean', 'term_end_at')) {
                $table->timestamp('term_end_at')->nullable()->after('appointed_at');
            }
        });
        
        // Add indexes (using try-catch to handle if they already exist)
        try {
            Schema::table('dean', function (Blueprint $table) {
                if (Schema::hasColumn('dean', 'user_id')) {
                    $table->index('user_id', 'dean_user_id_index');
                }
            });
        } catch (\Exception $e) {
            // Index may already exist
        }
        
        try {
            Schema::table('dean', function (Blueprint $table) {
                if (Schema::hasColumn('dean', 'college_id')) {
                    $table->index('college_id', 'dean_college_id_index');
                }
            });
        } catch (\Exception $e) {
            // Index may already exist
        }
        
        try {
            Schema::table('dean', function (Blueprint $table) {
                if (Schema::hasColumn('dean', 'college_code')) {
                    $table->index('college_code', 'dean_college_code_index');
                }
            });
        } catch (\Exception $e) {
            // Index may already exist
        }
        
        try {
            Schema::table('dean', function (Blueprint $table) {
                if (Schema::hasColumn('dean', 'dean_email')) {
                    $table->index('dean_email', 'dean_email_index');
                }
            });
        } catch (\Exception $e) {
            // Index may already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dean', function (Blueprint $table) {
            $columns = [
                'dean_id', 'user_id', 'dean_name', 'dean_email', 'dean_contact',
                'college_id', 'college_code', 'college_name', 'department',
                'is_active', 'appointed_at', 'term_end_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('dean', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
