<?php
// Resend adviser's credentials without touching adviser/adviser_details tables
// Usage: php tools/resend_adviser_credentials_simple.php OAPP2025121594

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrganizationApplication;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

$id = $argv[1] ?? null;
if (!$id) {
    fwrite(STDERR, "Usage: php tools/resend_adviser_credentials_simple.php <application_id>\n");
    exit(1);
}

$application = OrganizationApplication::find($id);
if (!$application) {
    fwrite(STDERR, "Application not found: $id\n");
    exit(2);
}

$adviserEmail = $application->adviser_email ?: ($application->proposed_adviser_1_email ?? null);
$adviserName = $application->adviser_name ?: ($application->proposed_adviser_1_name ?? 'Adviser');
$adviserDept = $application->adviser_department ?: ($application->proposed_adviser_1_department ?? '');
$orgAbbrev = $application->abbreviation ?: 'ORG';
$orgName = $application->organization_name ?: 'Organization';

if (!$adviserEmail) {
    fwrite(STDERR, "No adviser email on application $id\n");
    exit(3);
}

$user = User::where('user_email', $adviserEmail)->first();
if (!$user) {
    fwrite(STDERR, "No user found for adviser email: $adviserEmail\n");
    exit(4);
}

$cleanAbbrev = strtolower(preg_replace('/[^a-z0-9]/', '', $orgAbbrev));
$tempPassword = $cleanAbbrev . '@Adviser' . date('Y');

$user->user_password = Hash::make($tempPassword);
$user->must_change_password = true;
$user->save();

$data = [
    'name' => $user->complete_name ?: $adviserName,
    'username' => $user->username,
    'password' => $tempPassword,
    'email' => $user->user_email,
    'organization_name' => $orgName,
    'organization_abbreviation' => $orgAbbrev,
    'login_url' => url('/login'),
];

Mail::send('emails.adviser-credentials', $data, function ($message) use ($user, $orgName) {
    $message->to($user->user_email, $user->complete_name ?: 'Adviser')
        ->subject('OrgSync+ Adviser Account Credentials - ' . $orgName);
});

echo json_encode(['success' => true, 'username' => $user->username, 'email' => $user->user_email], JSON_PRETTY_PRINT) . PHP_EOL;
