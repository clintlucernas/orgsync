<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;

$apps = OrganizationApplication::where('sas_approval_status','approved')->orderBy('id','desc')->take(5)->get();
if ($apps->isEmpty()) {
    echo "No SAS-approved applications found.\n";
    exit(0);
}
foreach ($apps as $a) {
    echo "id={$a->id}, org={$a->organization_name}, abbrev={$a->abbreviation}, cd_status={$a->cd_approval_status}\n";
}
