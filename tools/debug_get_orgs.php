<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = (object)[
    'user_role' => 'adviser',
    'username' => 'janeth.ugang',
    'complete_name' => 'Janeth S. Ugang',
    'organization' => null
];

$ctrl = new \App\Http\Controllers\AdviserController();
$orgs = $ctrl->getOrganizationsForUser($user);
echo "Found orgs: \n";
print_r($orgs->pluck('orgs_id')->toArray());
