<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, boolean, json, integer
            $table->text('description')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert default maintenance mode setting
        DB::table('system_settings')->insert([
            'key' => 'maintenance_mode',
            'value' => '0',
            'type' => 'boolean',
            'description' => 'When enabled, displays maintenance notice to all users',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert maintenance message setting
        DB::table('system_settings')->insert([
            'key' => 'maintenance_message',
            'value' => 'OrgSync+ is currently on Maintenance for a better usage and convenience of the students. Thank You.',
            'type' => 'string',
            'description' => 'Message displayed during maintenance mode',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
