<?php

require __DIR__ . '/../vendor/autoload.php';

// Bootstrap the framework
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Http\Controllers\CdApprovalsController;
use Illuminate\Http\Request;

// Find a SAS-approved application that hasn't been CD approved yet
$appModel = OrganizationApplication::where('sas_approval_status', 'approved')
    ->where(function($q) {
        $q->whereNull('cd_approval_status')
          ->orWhere('cd_approval_status', 'pending')
          ->orWhere('cd_approval_status', 'under_review');
    })->first();

if (!$appModel) {
    echo "No suitable SAS-approved application found.\n";
    exit(0);
}

$controller = new CdApprovalsController();

$request = Request::create('/', 'POST', [
    'cd_comments' => 'Approved via test script',
    'final_approval_notes' => 'Auto-approved for testing',
    'pin_verified' => true
]);

$response = $controller->approve($request, $appModel->id);

if ($response instanceof Illuminate\Http\JsonResponse) {
    echo $response->getContent() . "\n";
} else {
    echo "Response: ";
    var_dump($response);
}

