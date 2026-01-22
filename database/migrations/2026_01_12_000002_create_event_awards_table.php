<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('event_awards', function (Blueprint $table) {
            $table->id();
            $table->string('event_id', 20);
            $table->string('orgs_id', 20);
            $table->string('award_title')->nullable();
            $table->string('award_category')->nullable();
            $table->string('awarding_body')->nullable();
            $table->date('award_date')->nullable();
            $table->text('description')->nullable();
            $table->string('certificate_path')->nullable();
            $table->enum('status', ['no_awards', 'submitted'])->default('submitted');
            $table->timestamps();
            
            $table->index('event_id');
            $table->index('orgs_id');
        });

        // Add column to events table to track if post-event form is completed
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'post_event_form_status')) {
                $table->enum('post_event_form_status', ['pending', 'completed', 'skipped'])->default('pending')->after('ev_status');
            }
        });
    }

    public function down()
    {
        Schema::dropIfExists('event_awards');
        
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('post_event_form_status');
        });
    }
};
