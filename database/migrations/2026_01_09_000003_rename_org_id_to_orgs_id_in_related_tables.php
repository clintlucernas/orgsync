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
        // Update org_events table - rename org_id to orgs_id
        if (Schema::hasColumn('org_events', 'org_id') && !Schema::hasColumn('org_events', 'orgs_id')) {
            Schema::table('org_events', function (Blueprint $table) {
                $table->renameColumn('org_id', 'orgs_id');
            });
            
            // Update column type to varchar to match organizations.orgs_id
            Schema::table('org_events', function (Blueprint $table) {
                $table->string('orgs_id', 20)->nullable()->change();
            });
        }

        // Update org_financials table - rename org_id to orgs_id
        if (Schema::hasColumn('org_financials', 'org_id') && !Schema::hasColumn('org_financials', 'orgs_id')) {
            Schema::table('org_financials', function (Blueprint $table) {
                $table->renameColumn('org_id', 'orgs_id');
            });
            
            // Update column type to varchar to match organizations.orgs_id
            Schema::table('org_financials', function (Blueprint $table) {
                $table->string('orgs_id', 20)->nullable()->change();
            });
        }

        // Update org_letters table - rename organization_id to orgs_id if needed
        if (Schema::hasColumn('org_letters', 'organization_id')) {
            // First check if orgs_id already exists
            if (!Schema::hasColumn('org_letters', 'orgs_id')) {
                Schema::table('org_letters', function (Blueprint $table) {
                    $table->renameColumn('organization_id', 'orgs_id');
                });
            }
        }

        // Update org_requests table - rename organization_id to orgs_id if needed
        if (Schema::hasColumn('org_requests', 'organization_id')) {
            // First check if orgs_id already exists
            if (!Schema::hasColumn('org_requests', 'orgs_id')) {
                Schema::table('org_requests', function (Blueprint $table) {
                    $table->renameColumn('organization_id', 'orgs_id');
                });
            }
        }

        // Add indexes for better performance
        Schema::table('org_events', function (Blueprint $table) {
            if (!$this->hasIndex('org_events', 'org_events_orgs_id_index')) {
                $table->index('orgs_id', 'org_events_orgs_id_index');
            }
        });

        Schema::table('org_financials', function (Blueprint $table) {
            if (!$this->hasIndex('org_financials', 'org_financials_orgs_id_index')) {
                $table->index('orgs_id', 'org_financials_orgs_id_index');
            }
        });
    }

    /**
     * Check if an index exists on a table
     */
    private function hasIndex(string $table, string $indexName): bool
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
        return count($indexes) > 0;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert org_events
        if (Schema::hasColumn('org_events', 'orgs_id') && !Schema::hasColumn('org_events', 'org_id')) {
            Schema::table('org_events', function (Blueprint $table) {
                $table->renameColumn('orgs_id', 'org_id');
            });
        }

        // Revert org_financials
        if (Schema::hasColumn('org_financials', 'orgs_id') && !Schema::hasColumn('org_financials', 'org_id')) {
            Schema::table('org_financials', function (Blueprint $table) {
                $table->renameColumn('orgs_id', 'org_id');
            });
        }

        // Revert org_letters
        if (Schema::hasColumn('org_letters', 'orgs_id') && !Schema::hasColumn('org_letters', 'organization_id')) {
            Schema::table('org_letters', function (Blueprint $table) {
                $table->renameColumn('orgs_id', 'organization_id');
            });
        }

        // Revert org_requests
        if (Schema::hasColumn('org_requests', 'orgs_id') && !Schema::hasColumn('org_requests', 'organization_id')) {
            Schema::table('org_requests', function (Blueprint $table) {
                $table->renameColumn('orgs_id', 'organization_id');
            });
        }
    }
};
