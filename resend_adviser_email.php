<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Adviser;

$adviserName = 'Marie Joy Alit';
$adviserEmail = 'kassieleron@gmail.com';
$orgName = 'Philippine Society of Information Technology Students';
$orgAbbreviation = 'PSITS';
$department = 'CCICT';
$temporaryPassword = 'PSITS.orgsync2025';

// Check if user exists
$existingUser = User::where('user_email', $adviserEmail)->first();

if ($existingUser) {
    echo "User already exists with email {$adviserEmail}\n";
    echo "Username: {$existingUser->username}\n";
    
    // Update password
    $existingUser->update([
        'user_password' => Hash::make($temporaryPassword),
        'must_change_password' => true,
    ]);
    
    $user = $existingUser;
    echo "Password updated.\n";
} else {
    // Generate user_id
    $latestUser = User::orderBy('user_id', 'desc')->first();
    $lastNumber = $latestUser ? (int) preg_replace('/[^0-9]/', '', $latestUser->user_id) : 0;
    $userId = 'USR' . str_pad($lastNumber + 1, 10, '0', STR_PAD_LEFT);
    
    // Create username
    $username = 'marie.alit';
    $counter = 1;
    while (User::where('username', $username)->exists()) {
        $username = 'marie.alit' . $counter;
        $counter++;
    }
    
    // Create user
    $user = User::create([
        'user_id' => $userId,
        'complete_name' => $adviserName,
        'username' => $username,
        'user_email' => $adviserEmail,
        'user_password' => Hash::make($temporaryPassword),
        'user_role' => 'adviser',
        'department' => $department,
        'organization' => $orgAbbreviation,
        'account_status' => 'active',
        'must_change_password' => true,
        'created_by' => 'system',
        'academic_year' => date('Y'),
    ]);
    
    echo "Created new user: {$username}\n";
}

// Check if adviser exists
$adviser = Adviser::where('user_id', $user->user_id)->first();
if (!$adviser) {
    // Create adviser with nullable orgs_id (make it null if not required)
    try {
        $adviser = Adviser::create([
            'user_id' => $user->user_id,
            'orgs_id' => null,  // Will be linked later
            'name' => $adviserName,
            'email' => $adviserEmail,
        ]);
        echo "Created adviser record.\n";
    } catch (Exception $e) {
        echo "Note: Could not create adviser record: " . $e->getMessage() . "\n";
    }
}

// Send email
try {
    $emailData = [
        'name' => $user->complete_name,
        'username' => $user->username,
        'password' => $temporaryPassword,
        'email' => $user->user_email,
        'organization_name' => $orgName,
        'organization_abbreviation' => $orgAbbreviation,
        'login_url' => url('/login')
    ];

    Mail::send('emails.adviser-credentials', $emailData, function ($message) use ($user, $orgName) {
        $message->to($user->user_email, $user->complete_name)
            ->subject('You Have Been Selected as Adviser for ' . $orgName . ' - OrgSync+ Login Credentials');
    });

    echo "\n✅ SUCCESS: Adviser credentials email sent to {$adviserEmail}\n";
    echo "Username: {$user->username}\n";
    echo "Password: {$temporaryPassword}\n";

} catch (Exception $e) {
    echo "\n❌ ERROR: Failed to send email: " . $e->getMessage() . "\n";
}
