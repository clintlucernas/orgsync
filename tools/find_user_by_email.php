<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$email = 'cmfc.ctumain@gmail.com';
$user = User::where('user_email', $email)->first();
if ($user) {
    echo "Found user id={$user->id}, username={$user->username}, user_id={$user->user_id}, orgs_id={$user->orgs_id}\n";
} else {
    echo "No user with email {$email}\n";
}
