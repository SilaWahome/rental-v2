<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$tenantDb = 'tenant_emmanuel';

// Connect to tenant_emmanuel directly
config(['database.connections.te' => array_merge(
    config('database.connections.mysql'),
    ['database' => $tenantDb]
)]);
DB::purge('te');

try {
    $tables = DB::connection('te')->select('SHOW TABLES');
    echo "Tables in $tenantDb (" . count($tables) . "):\n";
    foreach ($tables as $t) {
        $name = array_values((array)$t)[0];
        echo "  - $name\n";
    }

    // If users table exists, list users and create admin
    $hasUsers = false;
    foreach ($tables as $t) {
        if (array_values((array)$t)[0] === 'users') {
            $hasUsers = true;
            break;
        }
    }

    if ($hasUsers) {
        $users = DB::connection('te')->table('users')->get(['id','name','email','role']);
        echo "\nUsers (" . $users->count() . "):\n";
        foreach ($users as $u) {
            echo "  [{$u->id}] {$u->email} | " . ($u->role ?? 'N/A') . "\n";
        }

        // Upsert admin
        $email    = 'admin@emmanuel.localhost';
        $password = 'password123';
        $existing = DB::connection('te')->table('users')->where('email', $email)->first();

        if ($existing) {
            DB::connection('te')->table('users')->where('email', $email)->update([
                'password'   => Hash::make($password),
                'role'       => 'Superadmin',
                'updated_at' => now(),
            ]);
            echo "\n✅ Password RESET for: $email\n";
        } else {
            DB::connection('te')->table('users')->insert([
                'name'       => 'Emmanuel Admin',
                'email'      => $email,
                'password'   => Hash::make($password),
                'role'       => 'Superadmin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "\n✅ Created admin: $email\n";
        }
        echo "   Password : $password\n";
        echo "   Login URL: http://emmanuel.localhost/admin/login\n";
    } else {
        echo "\n⚠️  No 'users' table found. Need to run migrations.\n";
        echo "The migrations table tracks:\n";
        foreach ($tables as $t) {
            $name = array_values((array)$t)[0];
            if ($name === 'migrations') {
                $migs = DB::connection('te')->table('migrations')->get();
                foreach ($migs as $m) {
                    echo "  - {$m->migration}\n";
                }
            }
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
