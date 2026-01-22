<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Mail\OrganizationAccountCreated;

$appRecord = OrganizationApplication::find(10);
if (!$appRecord) {
    // fallback: use first available application
    $appRecord = OrganizationApplication::first();
}

if (!$appRecord) { echo "NO_APP\n"; exit; }

$credentials = ['username' => 'testuser', 'password' => 'testpass'];
$loginUrl = config('app.url').'/login';

$m = new OrganizationAccountCreated($appRecord, $credentials, $loginUrl);
try {
    $html = $m->render();
    $dir = storage_path('app/email-debug');
    if (!file_exists($dir)) mkdir($dir, 0755, true);
    $file = $dir . '/render_test_' . time() . '.html';
    file_put_contents($file, $html);
    echo "WROTE: $file\n";
} catch (Exception $e) {
    echo "ERR: " . $e->getMessage() . "\n";
}
