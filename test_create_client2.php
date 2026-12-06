<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "BOOTING APP...\n";
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "APP BOOTED.\n";
use App\Models\Client;

try {
    $client = new Client();
    $client->id = 'testclient2';
    $client->name = 'Test Client 2';
    $client->first_name = 'Test';
    $client->last_name = 'User';
    $client->email = 'testclient2@test.com';
    $client->password = 'Threatmatrix254#';
    $client->save();
    
    echo "Client created.\n";
    echo "Password in model: " . $client->password . "\n";
    
    $raw = DB::table('clients')->where('id', 'testclient2')->first();
    echo "Password in DB raw: " . $raw->password . "\n";
    
    $domains = DB::table('domains')->where('tenant_id', 'testclient2')->get();
    foreach ($domains as $d) {
        echo "Domain created: " . $d->domain . "\n";
    }
    
    // Clean up
    $client->delete();
    echo "Cleaned up.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
