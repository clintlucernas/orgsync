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
        // Try 'organizations' table first (standard Laravel naming), then 'organization'
        $tableName = Schema::hasTable('organizations') ? 'organizations' : 'organization';
        
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'orgs_displayed_name')) {
                    $table->string('orgs_displayed_name')->nullable()->after('orgs_name');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = Schema::hasTable('organizations') ? 'organizations' : 'organization';
        
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'orgs_displayed_name')) {
                    $table->dropColumn('orgs_displayed_name');
                }
            });
        }
    }
};
