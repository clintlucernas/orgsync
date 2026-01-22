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
        Schema::create('reports', function (Blueprint $table) {
            $table->string('report_id', 20)->primary();
            $table->string('orgs_id', 20)->nullable();
            $table->string('report_term', 100)->nullable();
            $table->string('report_overall_score', 100)->nullable();
            $table->string('report_notes', 255)->nullable();
            $table->timestamp('report_created_at')->useCurrent();
            $table->timestamp('report_updated_at')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('orgs_id')->references('orgs_id')->on('organizations')->onDelete('set null')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
