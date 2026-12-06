<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$emails = ['admin@luxehomes.com', 'silaswahomeg@gmail.com'];
foreach ($emails as $email) {
    $user = User::where('email', $email)->first();
    if ($user) {
        echo "=== USER: {$user->email} ===\n";
        print_r($user->toArray());
        echo "\n";
    }
}
