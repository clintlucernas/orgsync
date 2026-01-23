<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('signatory_routing', 'signature_image_path')) {
            Schema::table('signatory_routing', function (Blueprint $table) {
                $table->string('signature_image_path')->nullable()->after('signature_hash');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('signatory_routing', 'signature_image_path')) {
            Schema::table('signatory_routing', function (Blueprint $table) {
                $table->dropColumn('signature_image_path');
            });
        }
    }
};