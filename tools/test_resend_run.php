<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Services\AdviserAccountService;
use Illuminate\Support\Facades\Log;

$id = $argv[1] ?? 'OAPP2026011049';
$a = OrganizationApplication::find($id);
if (! $a) { echo "Application $id not found\n"; exit(1); }

$service = new AdviserAccountService();
try {
    $result = $service->createAdviserAccount(
        $a->adviser_name ?? 'Adviser',
        $a->adviser_email,
        $a->adviser_department,
        $a->abbreviation ?? '',
        $a->organization_name ?? '',
        $a->orgsync_organization_id ?? null
    );
    echo "Result:" . json_encode($result) . "\n";
} catch (\Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    Log::error('Test resend exception: '.$e->getMessage());
}
