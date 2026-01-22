<?php
// Trigger Phase 1 approval for a given application ID (CLI-safe)
// Usage: php tools/run_phase1.php OAPP2025121594

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\SasApprovalsController;
use App\Models\OrganizationApplication;

$id = $argv[1] ?? null;
if (!$id) {
    fwrite(STDERR, "Usage: php tools/run_phase1.php <application_id>\n");
    exit(1);
}

$application = OrganizationApplication::find($id);
if (!$application) {
    fwrite(STDERR, "Application not found: $id\n");
    exit(2);
}

$controller = new SasApprovalsController();
$response = $controller->approveOrganizationForOrgSync($id);

if (method_exists($response, 'getContent')) {
    echo $response->getContent(), "\n";
} else {
    var_dump($response);
}
