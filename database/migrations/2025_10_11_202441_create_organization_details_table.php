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
        Schema::create('organization_details', function (Blueprint $table) {
            $table->string('orgs_details_id')->primary();
            $table->string('orgs_id');
            $table->string('orgs_name');
            $table->string('orgs_type')->nullable();
            $table->string('orgs_adviser')->nullable();
            $table->boolean('orgs_status')->default(true);
            $table->integer('orgs_founded_year')->nullable();
            $table->text('orgs_desc')->nullable();
            $table->string('orgs_term')->nullable();
            $table->timestamp('orgs_created_at')->nullable();
            $table->timestamp('orgs_updated_at')->nullable();
            
            $table->foreign('orgs_id')->references('orgs_id')->on('organizations')->onDelete('cascade');
            $table->index('orgs_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_details');
    }
};
