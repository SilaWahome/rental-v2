<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Client;
use App\Models\User;

$clientId = 'emmanuel';
$client = Client::find($clientId);

if (!$client) {
    echo "Client $clientId not found in central DB.\n";
    exit;
}

echo "Client found. Initializing tenancy...\n";

$client->run(function($tenant) {
    echo "Current DB: " . DB::connection()->getDatabaseName() . "\n";
    $users = User::all();
    echo "Users in tenant DB (" . $users->count() . "):\n";
    foreach ($users as $user) {
        echo "- {$user->email} ({$user->role})\n";
    }
});
