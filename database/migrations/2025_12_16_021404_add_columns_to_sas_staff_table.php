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
        Schema::table('sas_staff', function (Blueprint $table) {
            $table->string('user_id', 50)->after('id')->nullable();
            $table->string('staff_name', 255)->after('user_id')->nullable();
            $table->string('staff_email', 255)->after('staff_name')->nullable();
            $table->string('staff_department', 255)->after('staff_email')->nullable();
            $table->string('staff_position', 100)->after('staff_department')->nullable();
            $table->string('staff_contact', 50)->after('staff_position')->nullable();
            
            // Add foreign key
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sas_staff', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'staff_name',
                'staff_email',
                'staff_department',
                'staff_position',
                'staff_contact'
            ]);
        });
    }
};
