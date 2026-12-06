<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Client;

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- Testing Impersonation Logic ---\n";

// 1. Pick a user
$user = User::where('email', 'silaswahomeg@gmail.com')->first();
if (!$user) {
    die("User silaswahomeg@gmail.com not found. Please run migrations/seeders.\n");
}
echo "Found User: {$user->name} ({$user->email})\n";

// 2. Find the tenant (Simulating logic in UsersTable.php)
$resident = $user->tenants()->first();
$client = $resident ? $resident->organization : null;

if (!$client) {
    echo "No resident link found. Checking fallback for Client admin...\n";
    $client = Client::where('email', $user->email)->first();
}

if (!$client) {
    // Fallback to the first client in the DB for testing purposes
    echo "No specific client found. Using first available client for simulation...\n";
    $client = Client::first();
}

if (!$client) {
    die("No clients found in database.\n");
}

echo "Target Client: {$client->name} (ID: {$client->id})\n";

// 3. Find domain
$domain = $client->domains()->first();
if (!$domain) {
    die("Client has no domains.\n");
}
echo "Target Domain: {$domain->domain}\n";

// 4. Generate Token
$token = Str::random(64);
Cache::put('login_token_' . $token, $user->email, now()->addMinutes(5));
echo "Generated Token: " . substr($token, 0, 10) . "...\n";

// 5. Verify Token in Cache
$cachedEmail = Cache::get('login_token_' . $token);
if ($cachedEmail === $user->email) {
    echo "SUCCESS: Token correctly stored in central cache.\n";
} else {
    echo "FAILURE: Token not found in cache.\n";
}

// 6. Construct URL
$protocol = 'http://'; // Assuming local dev
$port = 8000; // Artisan serve port
$domainWithPort = $domain->domain;
if (!in_array($port, [80, 443])) {
    $domainWithPort .= ':' . $port;
}
$targetPath = '/admin';
$url = $protocol . $domainWithPort . $targetPath . '?auth_token=' . $token;

echo "Final Redirect URL: {$url}\n";
echo "--- Test Complete ---\n";
