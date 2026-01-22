<?php

// Check existing SAS users
require_once __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Initialize Laravel's database connection
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Get all users with SAS_ prefix in username
    $sasUsers = DB::table('users')
        ->where('username', 'like', 'SAS_%')
        ->select('username', 'complete_name', 'user_email', 'user_role', 'user_created_at')
        ->orderBy('username')
        ->get();

    echo "=== Existing SAS Users ===\n";
    echo sprintf("%-20s %-25s %-30s %-15s %s\n", 
        "Username", "Name", "Email", "Role", "Created");
    echo str_repeat("-", 100) . "\n";

    foreach ($sasUsers as $user) {
        echo sprintf("%-20s %-25s %-30s %-15s %s\n", 
            $user->username, 
            $user->complete_name, 
            $user->user_email, 
            $user->user_role,
            $user->user_created_at
        );
    }

    echo "\nTotal SAS users: " . $sasUsers->count() . "\n";

    // Suggest available usernames
    $existingUsernames = $sasUsers->pluck('username')->toArray();
    $suggestions = ['SAS_Admin', 'SAS_Staff', 'SAS_John', 'SAS_Maria', 'SAS_Director', 'SAS_Assistant'];
    $available = array_diff($suggestions, $existingUsernames);

    if (!empty($available)) {
        echo "\n=== Available Username Suggestions ===\n";
        foreach ($available as $suggestion) {
            echo "• $suggestion\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Make sure you're running this from the Laravel project root.\n";
}