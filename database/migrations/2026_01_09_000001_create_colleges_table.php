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
        // Create colleges table
        Schema::create('colleges', function (Blueprint $table) {
            $table->unsignedTinyInteger('college_id')->primary();
            $table->string('college_code', 10)->unique(); // CAS, COE, CME, COT, COED, CCICT
            $table->string('college_name', 255);
            $table->string('college_description', 500)->nullable();
            $table->string('dean_email', 255)->nullable();
            $table->string('dean_name', 255)->nullable();
            $table->string('dean_user_id', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed the colleges data
        DB::table('colleges')->insert([
            ['college_id' => 1, 'college_code' => 'CAS', 'college_name' => 'College of Arts and Sciences', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['college_id' => 2, 'college_code' => 'COE', 'college_name' => 'College of Engineering', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['college_id' => 3, 'college_code' => 'CME', 'college_name' => 'College of Management and Entrepreneurship', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['college_id' => 4, 'college_code' => 'COT', 'college_name' => 'College of Technology', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['college_id' => 5, 'college_code' => 'COED', 'college_name' => 'College of Education', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['college_id' => 6, 'college_code' => 'CCICT', 'college_name' => 'College of Computer, Information and Communications Technology', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colleges');
    }
};
