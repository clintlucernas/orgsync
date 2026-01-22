<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement('ALTER TABLE advisers MODIFY orgs_id INT NULL');
    echo "ALTER TABLE advisers MODIFY orgs_id INT NULL; executed successfully\n";
} catch (\Exception $e) {
    echo "Failed to alter table: " . $e->getMessage() . "\n";
}
