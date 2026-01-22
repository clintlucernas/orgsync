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
        Schema::table('sas_staff', function (Blueprint $table) {
            $table->renameColumn('id', 'sas_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sas_staff', function (Blueprint $table) {
            $table->renameColumn('sas_id', 'id');
        });
    }
};
