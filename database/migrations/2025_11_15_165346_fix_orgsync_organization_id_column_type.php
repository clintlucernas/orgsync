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
        Schema::table('organization_applications', function (Blueprint $table) {
            // Change orgsync_organization_id from unsignedBigInteger to string
            // since OrgSync IDs are string-based like 'ORGS0001'
            if (Schema::hasColumn('organization_applications', 'orgsync_organization_id')) {
                $table->string('orgsync_organization_id', 20)->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            // Revert back to unsignedBigInteger if needed
            if (Schema::hasColumn('organization_applications', 'orgsync_organization_id')) {
                $table->unsignedBigInteger('orgsync_organization_id')->nullable()->change();
            }
        });
    }
};
