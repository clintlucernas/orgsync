<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== event_details table columns ===\n\n";
$columns = Schema::getColumnListing('event_details');
echo implode(', ', $columns) . "\n";

echo "\n=== Sample event_details record ===\n\n";
$ed = DB::table('event_details')->first();
if ($ed) {
    print_r((array)$ed);
}
