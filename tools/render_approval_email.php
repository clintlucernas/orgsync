<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Mail\OrganizationAccountCreated;

$appRecord = OrganizationApplication::where('sas_approval_status','approved')->first();
if (!$appRecord) {
    $appRecord = OrganizationApplication::first();
}

if (!$appRecord) { echo "NO_APP\n"; exit; }

$abbrev = strtolower(preg_replace('/[^a-z0-9]/','', $appRecord->abbreviation ?? 'org'));
$credentials = [
    'username' => $abbrev . 'orgsync',
    'password' => $abbrev . 'orgsyncplus$2025'
];

$loginUrl = config('app.url').'/login';

$m = new OrganizationAccountCreated($appRecord, $credentials, $loginUrl);
try {
    $html = $m->render();
    $dir = storage_path('app/email-debug');
    if (!file_exists($dir)) mkdir($dir, 0755, true);
    $file = $dir . '/approval_preview_' . time() . '.html';
    file_put_contents($file, $html);
    echo "WROTE: $file\n";
} catch (Exception $e) {
    echo "ERR: " . $e->getMessage() . "\n";
}
