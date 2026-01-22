<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Checking application status...\n";
$application = DB::connection('accreditation')->table('organization_applications')->where('id', 'OAPP2026010687')->first();
echo "cd_approval_status: " . ($application->cd_approval_status ?? 'null') . "\n";
echo "status: " . ($application->status ?? 'null') . "\n";
echo "final_status: " . ($application->final_status ?? 'null') . "\n";

echo "\nChecking users table...\n";
$user = DB::table('users')->where('user_email', 'cmfc.ctumain@gmail.com')->first();
if ($user) {
    echo "user found: " . $user->username . "\n";
    echo "orgs_id: " . ($user->orgs_id ?? 'null') . "\n";
    echo "user_role: " . $user->user_role . "\n";
} else {
    echo "No user found with that email\n";
}

echo "\nChecking organization_details...\n";
if ($user && $user->orgs_id) {
    $orgDetails = DB::table('organization_details')->where('orgs_id', $user->orgs_id)->first();
    if ($orgDetails) {
        echo "accreditation_status: " . ($orgDetails->accreditation_status ?? 'null') . "\n";
        echo "orgs_status: " . ($orgDetails->orgs_status ?? 'null') . "\n";
    } else {
        echo "No organization_details found\n";
    }
} else {
    echo "Cannot check - no user or no orgs_id\n";
}

echo "\nChecking account_portal_credentials...\n";
$cred = DB::connection('accreditation')->table('account_portal_credentials')->where('organization_email', 'cmfc.ctumain@gmail.com')->first();
if ($cred) {
    echo "Portal credential found\n";
    echo "username: " . $cred->username . "\n";
    echo "cd_approved_at: " . ($cred->cd_approved_at ?? 'null') . "\n";
} else {
    echo "No portal credentials found\n";
}
