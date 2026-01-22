<?php
/**
 * Test script to send adviser credentials email
 * Run this from the command line: php test_adviser_email.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

// Test data - CMFC Adviser
$testEmail = 'cmfc.ctumain+adviser@gmail.com';
$testName = 'Janeth S. Ugang';
$testUsername = 'janeth.ugang';
$testPassword = '@Adviser2026';
$orgName = 'CebuTech Multi-Faith Community';
$orgAbbreviation = 'CMFC';

echo "Testing adviser email sending...\n";
echo "Sending to: {$testEmail}\n";
echo "Adviser: {$testName}\n";
echo "Organization: {$orgName}\n\n";

try {
    $emailData = [
        'name' => $testName,
        'username' => $testUsername,
        'password' => $testPassword,
        'email' => $testEmail,
        'organization_name' => $orgName,
        'organization_abbreviation' => $orgAbbreviation,
        'login_url' => url('/login')
    ];

    Mail::send('emails.adviser-credentials', $emailData, function ($message) use ($testEmail, $testName, $orgName) {
        $message->to($testEmail, $testName)
            ->subject('You Have Been Selected as Adviser for ' . $orgName . ' - OrgSync+ Login Credentials');
    });

    echo "✅ Email sent successfully to {$testEmail}!\n";
    echo "\nCredentials sent:\n";
    echo "- Username: {$testUsername}\n";
    echo "- Password: {$testPassword}\n";
    echo "- Login URL: " . url('/login') . "\n";

} catch (\Exception $e) {
    echo "❌ Error sending email: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\nDone.\n";
