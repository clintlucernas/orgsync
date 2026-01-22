<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = 9;
$remarks = 'Test rejection';
$now = now();

$updateData = [
    'sas_status' => 'rejected',
    'overall_status' => 'rejected',
    'updated_at' => $now
];

if (Illuminate\Support\Facades\Schema::hasColumn('events', 'sas_rejected_at')) {
    $updateData['sas_rejected_at'] = $now;
}

if (Illuminate\Support\Facades\Schema::hasColumn('events', 'sas_remarks')) {
    $updateData['sas_remarks'] = $remarks;
}

try {
    Illuminate\Support\Facades\DB::table('events')->where('id', $id)->update($updateData);
    echo "Update succeeded\n";
} catch (Exception $e) {
    echo "Update failed: " . $e->getMessage() . "\n";
}
