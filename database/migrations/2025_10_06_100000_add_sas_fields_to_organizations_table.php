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
        Schema::table('organizations', function (Blueprint $table) {
            // Add new fields for SAS management
            $table->string('abbreviation', 50)->nullable()->after('orgs_name');
            $table->string('email')->nullable()->after('abbreviation');
            $table->string('logo_path')->nullable()->after('email');
            $table->string('status', 20)->default('active')->after('orgs_status');
            $table->string('president_name')->nullable()->after('status');
            $table->string('degree_program')->nullable()->after('president_name');
            $table->string('year_level', 20)->nullable()->after('degree_program');
            $table->string('contact_number', 20)->nullable()->after('year_level');
            $table->string('president_email')->nullable()->after('contact_number');
            $table->string('facebook_account')->nullable()->after('president_email');
            $table->string('student_id_number', 20)->nullable()->after('facebook_account');
            $table->string('username')->nullable()->after('student_id_number');
            $table->text('password')->nullable()->after('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn([
                'abbreviation',
                'email',
                'logo_path',
                'status',
                'president_name',
                'degree_program',
                'year_level',
                'contact_number',
                'president_email',
                'facebook_account',
                'student_id_number',
                'username',
                'password'
            ]);
        });
    }
};