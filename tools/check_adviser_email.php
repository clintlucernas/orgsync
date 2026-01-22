<?php
// One-off script to find a recent application with adviser email
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;

$a = OrganizationApplication::whereNotNull('adviser_email')->orderBy('id', 'desc')->first();
if ($a) {
    echo "FOUND:" . $a->id . "|" . ($a->adviser_email ?? '') . "\n";
} else {
    echo "NONE\n";
}
