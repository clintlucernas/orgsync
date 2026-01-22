<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Make the migration idempotent to avoid "table already exists" errors in environments
        // where a previous migration already created the `advisers` table.
        if (! Schema::hasTable('advisers')) {
            Schema::create('advisers', function (Blueprint $table) {
                $table->id();
                $table->string('user_id', 20);
                $table->string('orgs_id', 20);
                $table->string('name', 255);
                $table->string('email', 255)->unique();
                $table->timestamps();

                // Add keys only when creating the table
                $table->foreign('orgs_id')->references('orgs_id')->on('organizations');
                $table->foreign('user_id')->references('user_id')->on('users');
            });
        } else {
            // If the table already exists, add any missing columns/indices safely
            Schema::table('advisers', function (Blueprint $table) {
                if (! Schema::hasColumn('advisers', 'user_id')) {
                    $table->string('user_id', 20)->after('id');
                }
                if (! Schema::hasColumn('advisers', 'orgs_id')) {
                    $table->string('orgs_id', 20)->after('user_id');
                }
                if (! Schema::hasColumn('advisers', 'name')) {
                    $table->string('name', 255)->after('orgs_id');
                }
                if (! Schema::hasColumn('advisers', 'email')) {
                    $table->string('email', 255)->unique()->after('name');
                }
                if (! Schema::hasColumn('advisers', 'created_at') || ! Schema::hasColumn('advisers', 'updated_at')) {
                    $table->timestamps();
                }
            });

            // Attempt to add foreign keys if they aren't already present. Wrap in try/catch
            // because adding an FK that already exists or referencing a missing column would throw.
            try {
                Schema::table('advisers', function (Blueprint $table) {
                    $sm = Schema::getConnection()->getDoctrineSchemaManager();
                    // Add FK for orgs_id if the organizations table/column exists and FK not present
                    if (Schema::hasTable('organizations') && Schema::hasColumn('organizations', 'orgs_id')) {
                        // Use raw statement to avoid duplicate FK name issues; MySQL will error if FK exists.
                        DB::statement('ALTER TABLE `advisers` ADD CONSTRAINT `advisers_orgs_id_foreign` FOREIGN KEY (`orgs_id`) REFERENCES `organizations`(`orgs_id`)');
                    }
                });
            } catch (\Exception $e) {
                // Ignore - constraint probably already exists or cannot be added safely
            }

            try {
                Schema::table('advisers', function (Blueprint $table) {
                    if (Schema::hasTable('users') && Schema::hasColumn('users', 'user_id')) {
                        DB::statement('ALTER TABLE `advisers` ADD CONSTRAINT `advisers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`)');
                    }
                });
            } catch (\Exception $e) {
                // Ignore - constraint probably already exists or cannot be added safely
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advisers');
    }
};
