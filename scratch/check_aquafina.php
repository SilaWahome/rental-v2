<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;
use App\Models\User;

$tenant = Client::find('aquafina');
if (!$tenant) {
    echo "ERROR: Tenant 'aquafina' not found!\n";
    exit(1);
}

echo "Tenant found: {$tenant->id} - {$tenant->name}\n";
echo "Domains: " . $tenant->domains->pluck('domain')->join(', ') . "\n";

$dbName = 'tenant_' . $tenant->id;
echo "Expected DB: {$dbName}\n";

try {
    $databases = \DB::select("SHOW DATABASES LIKE '{$dbName}'");
    if (empty($databases)) {
        echo "ERROR: Database '{$dbName}' does NOT exist!\n";
        exit(1);
    }
    echo "Database '{$dbName}' exists.\n";
} catch (\Exception $e) {
    echo "ERROR checking DB: " . $e->getMessage() . "\n";
    exit(1);
}

try {
    tenancy()->initialize($tenant);
    echo "Tenancy initialized successfully.\n";
    echo "Active DB: " . \DB::connection()->getDatabaseName() . "\n";
    
    $users = User::all(['id', 'name', 'email']);
    echo "Users in tenant DB ({$users->count()}):\n";
    foreach ($users as $user) {
        echo "  - [{$user->id}] {$user->name} <{$user->email}>\n";
    }
} catch (\Exception $e) {
    echo "ERROR initializing tenancy: " . $e->getMessage() . "\n";
}
