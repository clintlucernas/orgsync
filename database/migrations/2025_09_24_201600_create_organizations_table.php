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
        Schema::create('organizations', function (Blueprint $table) {
            $table->string('orgs_id', 20)->primary();
            $table->string('user_id', 20)->nullable();
            $table->string('orgs_name', 100);
            $table->string('orgs_type', 100)->nullable();
            $table->boolean('orgs_status')->default(1);
            $table->year('orgs_founded_year')->nullable();
            $table->timestamp('orgs_created_at')->useCurrent();
            $table->timestamp('orgs_updated_at')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
