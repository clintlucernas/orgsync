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
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->string('organization_email')->after('abbreviation');
            $table->string('email_address')->after('contact_number');
            $table->string('student_id_number')->after('facebook_account');
            $table->string('cor_file_path')->nullable()->after('student_id_number');
            $table->string('username')->after('cor_file_path');
            $table->string('password')->after('username');
            $table->timestamp('applied_at')->nullable()->after('password');
            
            // Rename the existing email field to avoid confusion
            $table->renameColumn('email', 'president_email');
            
            // Make the old fields nullable as they might not be needed
            $table->string('logo_path')->nullable()->change();
            $table->string('student_id_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organization_applications', function (Blueprint $table) {
            $table->dropColumn([
                'organization_email',
                'email_address', 
                'student_id_number',
                'cor_file_path',
                'username',
                'password',
                'applied_at'
            ]);
            
            $table->renameColumn('president_email', 'email');
            
            $table->string('logo_path')->nullable(false)->change();
            $table->string('student_id_path')->nullable(false)->change();
        });
    }
};
