<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$sig = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVQI12NgYAAAAAMAASsJTYQAAAAASUVORK5CYII=';
$svc = app(\App\Services\SignatureManagementService::class);
$result = $svc->processSignatureApproval(9, 'college_dean', 'USR2026011060', 'Mary Jane', $sig, null, 'Test from script');
print_r($result);
