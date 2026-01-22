<?php
/**
 * Script to add/verify columns in OrgSync+ users table
 * Run this from the command line: php add_users_columns.php
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

// Clear config cache first
Artisan::call('config:clear');
echo "Config cache cleared.\n\n";

echo "Checking and adding columns to users table...\n\n";

$columnsToAdd = [
    'must_change_password' => "ADD COLUMN must_change_password TINYINT(1) DEFAULT 0 AFTER user_password",
    'account_status' => "ADD COLUMN account_status ENUM('active', 'inactive', 'suspended') DEFAULT 'active' AFTER user_role",
    'last_login_at' => "ADD COLUMN last_login_at TIMESTAMP NULL DEFAULT NULL",
    'organization' => "ADD COLUMN organization VARCHAR(255) NULL DEFAULT NULL"
];

$added = 0;
$skipped = 0;

foreach ($columnsToAdd as $column => $sql) {
    if (!Schema::hasColumn('users', $column)) {
        echo "Adding column: $column\n";
        try {
            DB::statement("ALTER TABLE users $sql");
            $added++;
            echo "  ✓ Successfully added $column\n";
        } catch (\Exception $e) {
            echo "  ✗ Error adding $column: " . $e->getMessage() . "\n";
        }
    } else {
        echo "Column already exists: $column (skipped)\n";
        $skipped++;
    }
}

echo "\n=== Summary ===\n";
echo "Added: $added columns\n";
echo "Skipped: $skipped columns\n";

// Now verify the accreditation database connection
echo "\n=== Verifying Accreditation Portal Database Connection ===\n";
echo "Using database: " . config('database.connections.accreditation.database') . "\n";

try {
    $result = DB::connection('accreditation')->table('account_portal_credentials')->count();
    echo "✓ Accreditation Portal connection successful\n";
    echo "  Found $result credential records\n";
    
    // Show sample data
    $sample = DB::connection('accreditation')->table('account_portal_credentials')->first();
    if ($sample) {
        echo "\n  Sample credential:\n";
        echo "    - Organization: " . ($sample->organization_name ?? 'N/A') . "\n";
        echo "    - Email: " . ($sample->organization_email ?? 'N/A') . "\n";
        echo "    - Username: " . ($sample->username ?? 'N/A') . "\n";
    }
} catch (\Exception $e) {
    echo "✗ Accreditation Portal connection failed: " . $e->getMessage() . "\n";
}

echo "\nDone!\n";
