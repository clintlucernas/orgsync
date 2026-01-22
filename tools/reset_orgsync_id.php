<?php
// Quick maintenance script to reset orgsync_organization_id for a given application.
// Usage: php tools/reset_orgsync_id.php "Organization Name" [application_id]

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrganizationApplication;

$orgName = $argv[1] ?? null;
$appId = $argv[2] ?? null;

if (!$orgName && !$appId) {
    fwrite(STDERR, "Usage: php tools/reset_orgsync_id.php \"Organization Name\" [application_id]\n");
    exit(1);
}

$query = OrganizationApplication::query();
if ($appId) {
    $query->where('id', $appId);
} elseif ($orgName) {
    $query->where('organization_name', $orgName);
}

$application = $query->first();
if (!$application) {
    echo "NOT_FOUND\n";
    exit(2);
}

$before = $application->orgsync_organization_id;
$application->orgsync_organization_id = null;
$application->save();

echo "FOUND: {$application->id} orgsync_id_before=" . ($before ?? 'null') . "\n";
echo "RESET_OK\n";
