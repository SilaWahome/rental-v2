<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;
use App\Models\User;

$tenant = Client::find('jasta');
if (!$tenant) {
    echo "ERROR: Tenant 'jasta' not found!\n";
    exit(1);
}

echo "Tenant found: {$tenant->id} - {$tenant->name}\n";
echo "Domains: " . $tenant->domains->pluck('domain')->join(', ') . "\n";

// Check if tenant DB exists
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

// Initialize tenancy and check users
try {
    tenancy()->initialize($tenant);
    echo "Tenancy initialized successfully.\n";
    echo "Active DB: " . \DB::connection('tenant_mysql')->getDatabaseName() . "\n";
    
    $users = User::all(['id', 'name', 'email']);
    echo "Users in tenant DB ({$users->count()}):\n";
    foreach ($users as $user) {
        echo "  - [{$user->id}] {$user->name} <{$user->email}>\n";
    }
    
    if ($users->isEmpty()) {
        echo "\nWARNING: No users found in tenant database! Creating admin user...\n";
        $user = User::create([
            'name' => 'Jasta Admin',
            'email' => 'admin@jasta.com',
            'password' => \Hash::make('password'),
        ]);
        echo "Created user: {$user->name} <{$user->email}> (password: 'password')\n";
    }
} catch (\Exception $e) {
    echo "ERROR initializing tenancy: " . $e->getMessage() . "\n";
}
