<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrgFinancialsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('org_financials')) {
            Schema::create('org_financials', function (Blueprint $table) {
                $table->increments('id');
                // support string orgs_id for compatibility with orgsync-laravel
                $table->string('orgs_id')->nullable();
                $table->decimal('expense', 12, 2)->default(0);
                $table->decimal('profit', 12, 2)->default(0);
                $table->decimal('total_money', 12, 2)->default(0);
                $table->timestamps();
                // skipping foreign key constraint to avoid type mismatches
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('org_financials');
    }
}
