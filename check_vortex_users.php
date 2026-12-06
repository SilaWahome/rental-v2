<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// List all databases
echo "=== All Databases ===\n";
$dbs = DB::select("SHOW DATABASES");
foreach ($dbs as $db) {
    $name = array_values((array)$db)[0];
    echo "  - $name\n";
}

echo "\n=== All Domains (central DB) ===\n";
$domains = DB::table('domains')->get();
foreach ($domains as $d) {
    echo "  tenant_id={$d->tenant_id}  domain={$d->domain}\n";
}

echo "\n=== All Clients (central DB) ===\n";
$clients = DB::table('clients')->get(['id','name']);
foreach ($clients as $c) {
    echo "  id={$c->id}  name={$c->name}\n";
}

// Check vortextenant
echo "\n=== Users in vortextenant DB ===\n";
try {
    config(['database.connections.vortex' => array_merge(
        config('database.connections.' . config('database.default')),
        ['database' => 'vortextenant']
    )]);
    $users = DB::connection('vortex')->table('users')->get(['id','name','email','role']);
    foreach ($users as $u) {
        echo "  [{$u->id}] {$u->email} | role={$u->role} | name={$u->name}\n";
    }
} catch (\Exception $e) {
    echo "  Error: " . $e->getMessage() . "\n";
}
