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
        // First, drop the problematic trigger
        DB::statement('DROP TRIGGER IF EXISTS organization_applications_before_insert');
        
        // Check if the table has any data that needs to be preserved
        $hasData = DB::table('organization_applications')->count() > 0;
        
        if ($hasData) {
            // If there's data, we need to handle it carefully
            $this->migrateWithData();
        } else {
            // If no data, we can simply recreate the table structure
            $this->migrateWithoutData();
        }
        
        // Recreate the trigger with proper ID handling
        $this->recreateTrigger();
    }
    
    private function migrateWithData()
    {
        // Create a temporary table with the new structure
        Schema::create('organization_applications_temp', function (Blueprint $table) {
            $table->string('id', 20)->primary();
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
        
        // Copy data from old table to new table with new ID format
        $oldData = DB::table('organization_applications')->get();
        foreach ($oldData as $index => $row) {
            $newId = 'APP' . str_pad($index + 1, 4, '0', STR_PAD_LEFT);
            
            DB::table('organization_applications_temp')->insert([
                'id' => $newId,
                'organization_name' => $row->organization_name,
                'abbreviation' => $row->abbreviation,
                'president_name' => $row->president_name,
                'degree_program' => $row->degree_program,
                'year_level' => $row->year_level,
                'contact_number' => $row->contact_number,
                'email' => $row->email,
                'facebook_account' => $row->facebook_account,
                'logo_path' => $row->logo_path,
                'student_id_path' => $row->student_id_path,
                'status' => $row->status,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }
        
        // Update the counter to reflect migrated data
        DB::table('id_counters')
            ->where('table_name', 'organization_applications')
            ->update(['current_number' => $oldData->count()]);
        
        // Drop old table and rename new one
        Schema::drop('organization_applications');
        Schema::rename('organization_applications_temp', 'organization_applications');
    }
    
    private function migrateWithoutData()
    {
        // Drop and recreate the table with the correct structure
        Schema::drop('organization_applications');
        
        Schema::create('organization_applications', function (Blueprint $table) {
            $table->string('id', 20)->primary();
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
    
    private function recreateTrigger()
    {
        // Create the trigger for organization_applications with string ID
        DB::statement("
            CREATE TRIGGER organization_applications_before_insert 
            BEFORE INSERT ON organization_applications 
            FOR EACH ROW 
            BEGIN 
                IF NEW.id IS NULL OR NEW.id = '' THEN
                    SET NEW.id = GetNextId('organization_applications');
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the trigger
        DB::statement('DROP TRIGGER IF EXISTS organization_applications_before_insert');
        
        // Recreate table with original structure
        Schema::drop('organization_applications');
        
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
};
