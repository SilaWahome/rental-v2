<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$client = App\Models\Client::latest()->first();
if (!$client) {
    echo "No client found.\n";
    exit;
}
echo "Client password: " . $client->password . "\n";
echo "Admin user:\n";
try {
    $client->run(function($tenant) {
        $u = App\Models\User::first();
        if ($u) {
            echo $u->email . ' - ' . $u->password . "\n";
        } else {
            echo "No user found in tenant DB.\n";
        }
    });
} catch (\Exception $e) {
    echo "Error running tenant: " . $e->getMessage() . "\n";
}
