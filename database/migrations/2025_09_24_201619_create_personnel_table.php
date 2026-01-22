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
        Schema::create('personnel', function (Blueprint $table) {
            $table->string('personnel_id', 20)->primary();
            $table->string('user_id', 20)->nullable();
            $table->string('pers_role', 100)->nullable();
            $table->timestamp('pers_created_at')->useCurrent();
            $table->timestamp('pers_updated_at')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel');
    }
};
