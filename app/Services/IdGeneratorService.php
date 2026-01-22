<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IdGeneratorService
{
    /**
     * Generate next ID for a given table
     *
     * @param string $tableName The table name (users, organizations, personnel, etc.)
     * @return string The formatted ID (US0001, ORGS0001, PERS0001, etc.)
     */
    public static function generateNextId(string $tableName): string
    {
        $nextId = '';
        
        // Call the stored procedure to generate next ID
        DB::statement('CALL GenerateNextId(?, @next_id)', [$tableName]);
        
        // Get the generated ID
        $result = DB::select('SELECT @next_id as next_id');
        
        return $result[0]->next_id ?? '';
    }
    
    /**
     * Get current counter for a table
     *
     * @param string $tableName
     * @return array
     */
    public static function getCounterInfo(string $tableName): array
    {
        $counter = DB::table('id_counters')
            ->where('table_name', $tableName)
            ->first();
            
        return $counter ? (array) $counter : [];
    }
    
    /**
     * Reset counter for a table (use with caution!)
     *
     * @param string $tableName
     * @param int $newNumber
     * @return bool
     */
    public static function resetCounter(string $tableName, int $newNumber = 0): bool
    {
        return DB::table('id_counters')
            ->where('table_name', $tableName)
            ->update(['current_number' => $newNumber]) > 0;
    }
    
    /**
     * Get all counters status
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getAllCounters()
    {
        return DB::table('id_counters')->get();
    }
    
    /**
     * Initialize counter for a new table
     *
     * @param string $tableName
     * @param string $prefix
     * @param int $padding
     * @return bool
     */
    public static function initializeCounter(string $tableName, string $prefix, int $padding = 4): bool
    {
        return DB::table('id_counters')->insert([
            'table_name' => $tableName,
            'prefix' => $prefix,
            'current_number' => 0,
            'padding' => $padding
        ]);
    }
    
    /**
     * Manually format an ID
     *
     * @param string $prefix
     * @param int $number
     * @param int $padding
     * @return string
     */
    public static function formatId(string $prefix, int $number, int $padding = 4): string
    {
        return $prefix . str_pad($number, $padding, '0', STR_PAD_LEFT);
    }
}