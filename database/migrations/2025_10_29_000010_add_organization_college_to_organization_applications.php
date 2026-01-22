<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('organization_applications') && !Schema::hasColumn('organization_applications', 'organization_college')) {
            Schema::table('organization_applications', function (Blueprint $table) {
                // add nullable string column for organization college, placed after organization_type if available
                $table->string('organization_college')->nullable()->after('organization_type');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('organization_applications') && Schema::hasColumn('organization_applications', 'organization_college')) {
            Schema::table('organization_applications', function (Blueprint $table) {
                $table->dropColumn('organization_college');
            });
        }
    }
};
