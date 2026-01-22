<?php
// Usage: php tools/find_application_by_abbr.php GAO
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrganizationApplication;

$abbr = $argv[1] ?? null;
if (!$abbr) {
    fwrite(STDERR, "Usage: php tools/find_application_by_abbr.php <abbreviation or fragment>\n");
    exit(1);
}

$apps = OrganizationApplication::where('abbreviation', $abbr)
    ->orWhere('organization_name', 'like', "%{$abbr}%")
    ->get();

if ($apps->isEmpty()) {
    echo "No applications found for '{$abbr}'\n";
    exit(0);
}

foreach ($apps as $app) {
    echo "ID: {$app->id}\n";
    echo "Organization: {$app->organization_name}\n";
    echo "Abbreviation: {$app->abbreviation}\n";
    echo "Adviser: " . ($app->adviser_name ?? 'N/A') . " <" . ($app->adviser_email ?? 'N/A') . ">\n";
    echo "OrgSync ID: " . ($app->orgsync_organization_id ?? 'N/A') . "\n";
    echo "---\n";
}
