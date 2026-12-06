<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'aquafina@daytoday.co.ke';

echo "=== CENTRAL IDENTITY CHECK ===\n";
$identity = \App\Models\CentralIdentity::where('email', $email)->first();
if ($identity) {
    echo "Found CentralIdentity:\n";
    echo "  tenant_id:      " . $identity->tenant_id . "\n";
    echo "  target_panel:   " . $identity->target_panel . "\n";
    echo "  redirect_domain:" . $identity->redirect_domain . "\n";
} else {
    echo "NO CentralIdentity found for $email\n";
}

echo "\n=== CLIENT CHECK ===\n";
$client = \App\Models\Client::find('aquafina');
if ($client) {
    echo "Found Client: aquafina\n";
    echo "  email:    " . $client->email . "\n";
    $domains = $client->domains()->pluck('domain')->toArray();
    echo "  domains:  " . implode(', ', $domains) . "\n";

    $dbName = $client->database()->getName();
    echo "  db_name:  $dbName\n";

    echo "\n=== TENANT DB USERS ===\n";
    try {
        tenancy()->initialize($client);
        $users = \App\Models\User::all(['email', 'role']);
        echo "  users count: " . $users->count() . "\n";
        foreach ($users as $u) {
            echo "  - " . $u->email . " (role: " . $u->role . ")\n";
        }
        tenancy()->end();
    } catch (\Exception $e) {
        echo "  ERROR: " . $e->getMessage() . "\n";
    }
} else {
    echo "NO Client 'aquafina' found in clients table\n";
    echo "\nExisting clients:\n";
    foreach (\App\Models\Client::all(['id', 'email']) as $c) {
        echo "  - " . $c->id . " / " . $c->email . "\n";
    }
}

echo "\n=== CENTRAL USERS TABLE ===\n";
$centralUsers = \Illuminate\Support\Facades\DB::table('users')->get(['id', 'email', 'role']);
foreach ($centralUsers as $u) {
    echo "  - " . $u->email . " (role: " . $u->role . ")\n";
}
