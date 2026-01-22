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
        // Clean existing test data
        $this->cleanTestData();
        
        // Create ID counter tables for auto-generation
        $this->createIdCounterTables();
        
        // Create stored procedures for ID generation
        $this->createIdGenerationProcedures();
        
        // Create triggers for auto-ID generation
        $this->createAutoIdTriggers();
    }
    
    /**
     * Clean test data from all tables
     */
    private function cleanTestData(): void
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clean organizations (seeded test data) - only if table exists
        if (Schema::hasTable('organization')) {
            DB::table('organization')->where('orgs_id', 'LIKE', 'ORG%')->delete();
        }
        
        // Clean users (if any test users exist)
        if (Schema::hasTable('users')) {
            DB::table('users')->whereIn('user_role', ['test', 'sample'])->delete();
        }
        
        // Clean personnel test data
        if (Schema::hasTable('personnel')) {
            DB::table('personnel')->where('personnel_id', 'LIKE', 'PERS%')->delete();
        }
        
        // Clean reports test data
        if (Schema::hasTable('reports')) {
            DB::table('reports')->where('report_id', 'LIKE', 'RPT%')->delete();
        }
        
        // Clean organization applications test data
        if (Schema::hasTable('organization_applications')) {
            DB::table('organization_applications')
                ->whereIn('organization_name', ['SC', 'CSS', 'CAS', 'EC', 'BBT', 'DS', 'BC', 'MS'])
                ->delete();
        }
            
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
    
    /**
     * Create tables to track ID counters
     */
    private function createIdCounterTables(): void
    {
        Schema::create('id_counters', function (Blueprint $table) {
            $table->string('table_name', 50)->primary();
            $table->string('prefix', 10);
            $table->integer('current_number')->default(0);
            $table->integer('padding')->default(4);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
        
        // Insert initial counter values
        $counters = [
            ['table_name' => 'users', 'prefix' => 'US', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'organizations', 'prefix' => 'ORGS', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'personnel', 'prefix' => 'PERS', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'reports', 'prefix' => 'RPT', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'organization_applications', 'prefix' => 'APP', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'events', 'prefix' => 'EVT', 'current_number' => 0, 'padding' => 4],
            ['table_name' => 'announcements', 'prefix' => 'ANN', 'current_number' => 0, 'padding' => 4],
        ];
        
        foreach ($counters as $counter) {
            DB::table('id_counters')->insert($counter);
        }
    }
    
    /**
     * Create stored procedures for ID generation
     */
    private function createIdGenerationProcedures(): void
    {
        // Drop procedure if exists
        DB::statement('DROP PROCEDURE IF EXISTS GenerateNextId');
        
        // Create procedure to generate next ID
        DB::statement("
            CREATE PROCEDURE GenerateNextId(
                IN table_name_param VARCHAR(50),
                OUT next_id VARCHAR(20)
            )
            BEGIN
                DECLARE current_num INT;
                DECLARE prefix_val VARCHAR(10);
                DECLARE padding_val INT;
                
                -- Get current counter info
                SELECT current_number, prefix, padding 
                INTO current_num, prefix_val, padding_val
                FROM id_counters 
                WHERE table_name = table_name_param;
                
                -- Increment counter
                SET current_num = current_num + 1;
                
                -- Update counter
                UPDATE id_counters 
                SET current_number = current_num 
                WHERE table_name = table_name_param;
                
                -- Generate formatted ID
                SET next_id = CONCAT(prefix_val, LPAD(current_num, padding_val, '0'));
            END
        ");
        
        // Create function to get next ID (for use in triggers)
        DB::statement('DROP FUNCTION IF EXISTS GetNextId');
        DB::statement("
            CREATE FUNCTION GetNextId(table_name_param VARCHAR(50)) 
            RETURNS VARCHAR(20)
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE next_id VARCHAR(20);
                CALL GenerateNextId(table_name_param, next_id);
                RETURN next_id;
            END
        ");
    }
    
    /**
     * Create triggers for auto-ID generation
     */
    private function createAutoIdTriggers(): void
    {
        // Users table trigger
        DB::statement('DROP TRIGGER IF EXISTS users_before_insert');
        DB::statement("
            CREATE TRIGGER users_before_insert 
            BEFORE INSERT ON users 
            FOR EACH ROW 
            BEGIN 
                IF NEW.user_id IS NULL OR NEW.user_id = '' THEN
                    SET NEW.user_id = GetNextId('users');
                END IF;
            END
        ");
        
        // Organizations table trigger
        DB::statement('DROP TRIGGER IF EXISTS organizations_before_insert');
        DB::statement("
            CREATE TRIGGER organizations_before_insert 
            BEFORE INSERT ON organizations 
            FOR EACH ROW 
            BEGIN 
                IF NEW.orgs_id IS NULL OR NEW.orgs_id = '' THEN
                    SET NEW.orgs_id = GetNextId('organizations');
                END IF;
            END
        ");
        
        // Personnel table trigger
        DB::statement('DROP TRIGGER IF EXISTS personnel_before_insert');
        DB::statement("
            CREATE TRIGGER personnel_before_insert 
            BEFORE INSERT ON personnel 
            FOR EACH ROW 
            BEGIN 
                IF NEW.personnel_id IS NULL OR NEW.personnel_id = '' THEN
                    SET NEW.personnel_id = GetNextId('personnel');
                END IF;
            END
        ");
        
        // Reports table trigger
        DB::statement('DROP TRIGGER IF EXISTS reports_before_insert');
        DB::statement("
            CREATE TRIGGER reports_before_insert 
            BEFORE INSERT ON reports 
            FOR EACH ROW 
            BEGIN 
                IF NEW.report_id IS NULL OR NEW.report_id = '' THEN
                    SET NEW.report_id = GetNextId('reports');
                END IF;
            END
        ");
        
        // Organization Applications table trigger (if it has an ID field)
        try {
            DB::statement('DROP TRIGGER IF EXISTS organization_applications_before_insert');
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
        } catch (Exception $e) {
            // Skip if organization_applications doesn't have an id field
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers
        DB::statement('DROP TRIGGER IF EXISTS users_before_insert');
        DB::statement('DROP TRIGGER IF EXISTS organizations_before_insert');
        DB::statement('DROP TRIGGER IF EXISTS personnel_before_insert');
        DB::statement('DROP TRIGGER IF EXISTS reports_before_insert');
        DB::statement('DROP TRIGGER IF EXISTS organization_applications_before_insert');
        
        // Drop procedures and functions
        DB::statement('DROP FUNCTION IF EXISTS GetNextId');
        DB::statement('DROP PROCEDURE IF EXISTS GenerateNextId');
        
        // Drop counter table
        Schema::dropIfExists('id_counters');
    }
};
