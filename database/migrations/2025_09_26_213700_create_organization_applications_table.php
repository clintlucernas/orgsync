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
        Schema::create('organization_applications', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('abbreviation');
            $table->string('president_name');
            $table->string('degree_program');
            $table->string('year_level');
            $table->string('contact_number');
            $table->string('email');
            $table->string('facebook_account')->nullable();
            $table->string('logo_path');
            $table->string('student_id_path');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_applications');
    }
};
