<?php
/**
 * Simple script to test database connection without Laravel
 */

$host = '127.0.0.1';
$db = 'orgsync';
$user = 'root';
$pass = '';

echo "Testing database connection...\n\n";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to database: $db\n\n";
    
    // Check account_portal_credentials table
    echo "=== account_portal_credentials table ===\n";
    $stmt = $pdo->query("DESCRIBE account_portal_credentials");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Columns:\n";
    foreach ($columns as $col) {
        echo "  - {$col['Field']} ({$col['Type']})\n";
    }
    
    // Count records
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM account_portal_credentials");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nRecords: {$result['cnt']}\n";
    
    // Check for new columns
    echo "\n=== Checking new columns ===\n";
    $newColumns = ['temp_password', 'temp_password_expires_at', 'cd_approved_at', 'orgsync_synced_at'];
    foreach ($newColumns as $col) {
        $exists = false;
        foreach ($columns as $c) {
            if ($c['Field'] === $col) {
                $exists = true;
                break;
            }
        }
        echo ($exists ? "✓" : "✗") . " $col\n";
    }
    
    // Check users table
    echo "\n=== users table ===\n";
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE user_role = 'organization'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Organization users: {$result['cnt']}\n";
    
} catch (PDOException $e) {
    echo "✗ Connection failed: " . $e->getMessage() . "\n";
}

echo "\nDone!\n";
