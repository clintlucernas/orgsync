<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\DB;

$appId = 'OAPP2026010687';

// Get current status
$application = OrganizationApplication::find($appId);

if (!$application) {
    echo "Application not found!\n";
    exit(1);
}

echo "Current Status:\n";
echo "- sas_approval_status: " . ($application->sas_approval_status ?? 'null') . "\n";
echo "- cd_approval_status: " . ($application->cd_approval_status ?? 'null') . "\n";
echo "- status: " . ($application->status ?? 'null') . "\n";
echo "- final_status: " . ($application->final_status ?? 'null') . "\n";
echo "- application_stage: " . ($application->application_stage ?? 'null') . "\n";

// Reset the application status to pending
echo "\nResetting application status to pending...\n";

$application->update([
    'sas_approval_status' => 'pending',
    'cd_approval_status' => 'pending',
    'status' => 'pending',
    'final_status' => 'pending',
    'application_stage' => 'submitted',
    'sas_reviewed_at' => null,
    'sas_reviewed_by' => null,
    'cd_reviewed_at' => null,
    'cd_reviewed_by' => null,
    'adviser_account_created' => false,
    'orgsync_organization_id' => null
]);

echo "Application reset successfully!\n";

// Verify
$application->refresh();
echo "\nNew Status:\n";
echo "- sas_approval_status: " . ($application->sas_approval_status ?? 'null') . "\n";
echo "- cd_approval_status: " . ($application->cd_approval_status ?? 'null') . "\n";
echo "- status: " . ($application->status ?? 'null') . "\n";
echo "- final_status: " . ($application->final_status ?? 'null') . "\n";
echo "- application_stage: " . ($application->application_stage ?? 'null') . "\n";
