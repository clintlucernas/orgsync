<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$username = $argv[1] ?? null;
if (!$username) { fwrite(STDERR, "Usage: php tools/print_user.php <username>\n"); exit(1);} 
$u = User::where('username', $username)->first();
if ($u) {
    echo 'USER:' . $u->user_id . ' role=' . $u->user_role . ' orgs_id=' . $u->orgs_id . PHP_EOL;
} else {
    echo 'NOUSER' . PHP_EOL;
}
