<?php
// Resend adviser's credentials for a given application ID
// Usage: php tools/resend_adviser_credentials.php OAPP2025121594

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrganizationApplication;
use App\Services\AdviserAccountService;

$id = $argv[1] ?? null;
if (!$id) {
    fwrite(STDERR, "Usage: php tools/resend_adviser_credentials.php <application_id>\n");
    exit(1);
}

$application = OrganizationApplication::find($id);
if (!$application) {
    fwrite(STDERR, "Application not found: $id\n");
    exit(2);
}

$adviserName = $application->adviser_name ?: ($application->proposed_adviser_1_name ?? null);
$adviserEmail = $application->adviser_email ?: ($application->proposed_adviser_1_email ?? null);
$adviserDept = $application->adviser_department ?: ($application->proposed_adviser_1_department ?? '');
$orgAbbrev = $application->abbreviation ?: 'ORG';
$orgName = $application->organization_name ?: 'Organization';

if (!$adviserName || !$adviserEmail) {
    fwrite(STDERR, "Missing adviser name/email on application $id\n");
    exit(3);
}

$service = new AdviserAccountService();
$result = $service->createAdviserAccount($adviserName, $adviserEmail, $adviserDept, $orgAbbrev, $orgName);

echo json_encode($result, JSON_PRETTY_PRINT) . PHP_EOL;
