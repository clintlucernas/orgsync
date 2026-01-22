<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds a `concern_request_id` column to `org_letters` and backfills from existing `remarks` values.
     */
    public function up()
    {
        Schema::table('org_letters', function (Blueprint $table) {
            $table->string('concern_request_id', 20)->nullable()->after('remarks');
            $table->index('concern_request_id');
        });

        // Backfill from remarks (legacy format: 'concern_request_id:CR000123')
        $letters = DB::table('org_letters')->select('document_id', 'remarks')->get();
        foreach ($letters as $letter) {
            if (empty($letter->remarks)) continue;
            if (preg_match('/concern_request_id:\s*([A-Z0-9_-]+)/i', $letter->remarks, $m)) {
                $requestId = $m[1];
                DB::table('org_letters')->where('document_id', $letter->document_id)->update(['concern_request_id' => $requestId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('org_letters', function (Blueprint $table) {
            $table->dropIndex(['concern_request_id']);
            $table->dropColumn('concern_request_id');
        });
    }
};
