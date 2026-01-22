<?php

// Test SAS_Junryl login credentials
require_once __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Initialize Laravel's database connection
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $username = 'SAS_Junryl';
    
    // Get the user from database
    $user = DB::table('users')
        ->where('username', $username)
        ->select('username', 'complete_name', 'user_email', 'user_role', 'user_password', 'account_status')
        ->first();

    if (!$user) {
        echo "❌ User '$username' not found in database.\n";
        exit(1);
    }

    echo "=== SAS_Junryl Account Details ===\n";
    echo "Username: {$user->username}\n";
    echo "Name: {$user->complete_name}\n";
    echo "Email: {$user->user_email}\n";
    echo "Role: {$user->user_role}\n";
    echo "Account Status: {$user->account_status}\n";
    echo "Password Hash: " . substr($user->user_password, 0, 30) . "...\n";
    
    // Test if password is properly hashed
    if (strlen($user->user_password) < 50) {
        echo "\n⚠️  WARNING: Password appears to be unhashed (too short)!\n";
        echo "Password length: " . strlen($user->user_password) . " characters\n";
        echo "Expected: 60+ characters for bcrypt hash\n";
        
        // If password is not hashed, hash it now
        if (strlen($user->user_password) < 50) {
            echo "\n🔧 Fixing password hash...\n";
            $hashedPassword = Hash::make($user->user_password);
            
            DB::table('users')
                ->where('username', $username)
                ->update(['user_password' => $hashedPassword]);
                
            echo "✅ Password has been properly hashed and updated in database.\n";
            echo "New hash: " . substr($hashedPassword, 0, 30) . "...\n";
        }
    } else {
        echo "\n✅ Password appears to be properly hashed.\n";
    }
    
    // Check account status
    if ($user->account_status !== 'active') {
        echo "\n⚠️  Account status is: {$user->account_status}\n";
        echo "Setting account status to 'active'...\n";
        
        DB::table('users')
            ->where('username', $username)
            ->update(['account_status' => 'active']);
            
        echo "✅ Account status updated to 'active'.\n";
    }
    
    echo "\n=== Login Test Instructions ===\n";
    echo "1. Go to: http://localhost/orgsync-laravel/login\n";
    echo "2. Use these credentials:\n";
    echo "   Username: SAS_Junryl\n";
    echo "   Password: [the original password you set]\n";
    echo "3. Should redirect to: /dashboard/admin\n";
    echo "\n✅ Account setup completed successfully!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Make sure you're running this from the Laravel project root.\n";
}