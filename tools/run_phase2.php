<?php
// Trigger Phase 2 final approval for a given application ID (CLI)
// Usage: php tools/run_phase2.php OAPP2025121594 1

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Container\Container;
use App\Http\Controllers\SasApprovalsController;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\Session;

$id = $argv[1] ?? null;
$sel = $argv[2] ?? '1';
if (!$id) {
    fwrite(STDERR, "Usage: php tools/run_phase2.php <application_id> [selected_adviser_number]\n");
    exit(1);
}

$application = OrganizationApplication::find($id);
if (!$application) {
    fwrite(STDERR, "Application not found: $id\n");
    exit(2);
}

// Bind a fake request with required inputs
$request = Request::create('/cli/final-approve', 'POST', [
    'selected_adviser_number' => (int)$sel,
    'comments' => 'CLI-approved.',
    'final_approval_notes' => 'Approved via CLI script for testing.'
]);

Container::getInstance()->instance('request', $request);

// Seed minimal session context expected by controller auth check
session(['user_role' => 'sas', 'username' => 'SAS_Admin']);

$controller = new SasApprovalsController();
$response = $controller->finalApproveOrganization($id);

if (method_exists($response, 'getContent')) {
    echo $response->getContent(), "\n";
} else {
    var_dump($response);
}
