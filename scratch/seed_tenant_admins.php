<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

foreach (Client::all() as $client) {
    echo "Processing Client: {$client->id} ({$client->name})\n";

    $client->run(function ($tenant) {
        $admin = User::updateOrCreate(
            ['email' => $tenant->email],
            [
                'name' => 'Administrator',
                'password' => Hash::make($tenant->password),
                'role' => 'Superadmin',
                'is_suspended' => false,
            ]
        );
        echo "  Created Admin User: {$admin->email}\n";

        $currency = ($tenant->country === 'Ugandan') ? 'UGX' : 'KES';
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => $tenant->name,
                'email' => $tenant->email,
                'currency' => $currency,
                'logo' => $tenant->logo ?? null,
                'favicon' => $tenant->favicon ?? null,
            ]
        );
        echo "  Created Settings record.\n";
    });
    echo "---------------------------\n";
}
echo "All existing tenants initialized!\n";
