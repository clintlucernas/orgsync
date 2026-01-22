<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrgEventsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('org_events')) {
            Schema::create('org_events', function (Blueprint $table) {
                $table->increments('event_id');
                // use orgs_id (string) for orgsync-laravel compatibility
                $table->string('orgs_id')->nullable();
                $table->string('event_name')->nullable();
                $table->string('award_earned')->nullable();
                $table->tinyInteger('is_sdg_event')->default(0);
                $table->tinyInteger('is_collab_sao')->default(0);
                $table->integer('submission_late_count')->default(0);
                $table->timestamps();
                // do not add foreign key constraint because `organizations.orgs_id` is a string in this app
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('org_events');
    }
}
