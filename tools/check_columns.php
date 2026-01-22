<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cols = ['sas_rejected_at','adviser_rejected_at','dean_rejected_at','campus_director_rejected_at'];
foreach ($cols as $c) {
    echo $c . ': ' . (Illuminate\Support\Facades\Schema::hasColumn('events', $c) ? 'YES' : 'NO') . PHP_EOL;
}
