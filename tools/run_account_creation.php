<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Services\OrganizationAccountService;

$application = OrganizationApplication::find(15);
if (!$application) {
    echo "Application id=15 not found\n";
    exit(1);
}

$service = new OrganizationAccountService();
try {
    $abbrev = strtolower(preg_replace('/[^a-z0-9]/','', $application->abbreviation ?? 'org'));
    $password = $abbrev . 'orgsyncplus$2025';
    $username = $abbrev . 'orgsync';
    $org = App\Models\Organization::where('abbreviation', $application->abbreviation)->first();
    $orgsId = $org ? $org->orgs_id : null;

    $result = $service->createAccountAndSendEmail($application, $password, $orgsId, $username);
    echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
