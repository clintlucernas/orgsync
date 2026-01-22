<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Models\Organization;
use App\Models\OrganizationDetail;

$id = $argv[1] ?? 'OAPP2026011049';
$a = OrganizationApplication::find($id);
if (! $a) { echo "Application $id not found\n"; exit(1); }

$orgsSeqId = null;
if (! $orgsSeqId) {
    $organization = Organization::where('orgs_name', 'LIKE', "%{$a->organization_name}%")->first();
    if (! $organization) {
        $orgDetail = OrganizationDetail::where('orgs_name', 'LIKE', "%{$a->organization_name}%")->first();
        $organization = $orgDetail ? Organization::where('orgs_details_id', $orgDetail->orgs_details_id)->first() : null;
    }
    $orgsSeqId = $organization ? $organization->seq_id : null;
}

echo "Resolved orgsSeqId: "; echo is_null($orgsSeqId) ? 'NULL' : $orgsSeqId; echo PHP_EOL;
