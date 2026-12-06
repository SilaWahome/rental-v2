<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

tenancy()->central(function() {
    echo "Syncing central identity...\n";
    // Sync all Saas Users
    foreach (\App\Models\User::all() as $user) {
        \App\Models\CentralIdentity::updateOrCreate(
            ['email' => $user->email],
            [
                'target_panel' => 'saas',
                'tenant_id' => null,
                'redirect_domain' => 'housing.luxenetworks.co.ke', // Default
            ]
        );
    }
});

\App\Models\Client::chunk(10, function($clients) {
    foreach ($clients as $client) {
        tenancy()->initialize($client);
        
        $domain = $client->domains()->first()?->domain;
        
        // Sync tenant users (admins)
        foreach (\App\Models\User::all() as $user) {
            tenancy()->central(function() use ($user, $client, $domain) {
                \App\Models\CentralIdentity::updateOrCreate(
                    ['email' => $user->email],
                    [
                        'target_panel' => 'admin',
                        'tenant_id' => $client->id,
                        'redirect_domain' => $domain
                    ]
                );
            });
        }
        
        // Sync residents (tenants)
        foreach (\App\Models\Tenant::all() as $tenantUser) {
            tenancy()->central(function() use ($tenantUser, $client, $domain) {
                \App\Models\CentralIdentity::updateOrCreate(
                    ['email' => $tenantUser->email],
                    [
                        'target_panel' => 'tenant',
                        'tenant_id' => $client->id,
                        'redirect_domain' => $domain
                    ]
                );
            });
        }
        
        tenancy()->end();
    }
});
echo "Done!\n";
