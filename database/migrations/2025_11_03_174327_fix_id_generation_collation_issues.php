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
        // Fix collation issues by recreating the stored procedures with explicit collation
        
        // Drop existing procedures and functions
        DB::statement('DROP FUNCTION IF EXISTS GetNextId');
        DB::statement('DROP PROCEDURE IF EXISTS GenerateNextId');
        
        // Create improved procedure with collation handling
        DB::statement("
            CREATE PROCEDURE GenerateNextId(
                IN table_name_param VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                OUT next_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
            )
            BEGIN
                DECLARE current_num INT DEFAULT 0;
                DECLARE prefix_val VARCHAR(10) DEFAULT '';
                DECLARE padding_val INT DEFAULT 4;
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    SET next_id = 'ERROR';
                END;
                
                START TRANSACTION;
                
                -- Get current counter info with explicit collation
                SELECT current_number, prefix, padding 
                INTO current_num, prefix_val, padding_val
                FROM id_counters 
                WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
                
                -- Increment counter
                SET current_num = current_num + 1;
                
                -- Update counter
                UPDATE id_counters 
                SET current_number = current_num 
                WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
                
                -- Generate formatted ID
                SET next_id = CONCAT(prefix_val, LPAD(current_num, padding_val, '0'));
                
                COMMIT;
            END
        ");
        
        // Create simplified function that doesn't use the procedure (to avoid nested calls)
        DB::statement("
            CREATE FUNCTION GetNextId(table_name_param VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci) 
            RETURNS VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE current_num INT DEFAULT 0;
                DECLARE prefix_val VARCHAR(10) DEFAULT '';
                DECLARE padding_val INT DEFAULT 4;
                DECLARE next_id VARCHAR(20) DEFAULT '';
                
                -- Get current counter info with explicit collation
                SELECT current_number + 1, prefix, padding 
                INTO current_num, prefix_val, padding_val
                FROM id_counters 
                WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
                
                -- Update counter
                UPDATE id_counters 
                SET current_number = current_num 
                WHERE table_name COLLATE utf8mb4_unicode_ci = table_name_param COLLATE utf8mb4_unicode_ci;
                
                -- Generate formatted ID
                SET next_id = CONCAT(prefix_val, LPAD(current_num, padding_val, '0'));
                
                RETURN next_id;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This will be handled by the main migration rollback
    }
};
