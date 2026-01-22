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
        // Only run if the table exists
        if (!Schema::hasTable('orgsofficers_details')) {
            return;
        }
        
        Schema::table('orgsofficers_details', function (Blueprint $table) {
            if (!Schema::hasColumn('orgsofficers_details', 'offi_det_contact')) {
                $table->string('offi_det_contact', 50)->nullable();
            }
            if (!Schema::hasColumn('orgsofficers_details', 'offi_det_email')) {
                $table->string('offi_det_email', 255)->nullable();
            }
            if (!Schema::hasColumn('orgsofficers_details', 'offi_det_cor_path')) {
                $table->string('offi_det_cor_path', 500)->nullable()->comment('Certificate of Registration file path');
            }
            if (!Schema::hasColumn('orgsofficers_details', 'offi_det_signature_path')) {
                $table->string('offi_det_signature_path', 500)->nullable()->comment('Signature image file path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orgsofficers_details', function (Blueprint $table) {
            $table->dropColumn([
                'offi_det_contact',
                'offi_det_email',
                'offi_det_cor_path',
                'offi_det_signature_path'
            ]);
        });
    }
};
