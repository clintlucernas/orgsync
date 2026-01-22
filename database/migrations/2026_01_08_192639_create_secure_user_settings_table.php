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
        Schema::create('secure_user_settings', function (Blueprint $table) {
            $table->id();
            $table->string('username', 100)->unique();
            $table->string('user_role', 50)->nullable();
            $table->string('signature_pin', 10)->nullable();
            $table->text('settings_json')->nullable(); // For additional settings if needed
            $table->timestamps();
            
            $table->index('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secure_user_settings');
    }
};
