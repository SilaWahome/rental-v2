<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\User;
use App\Models\Tenant;
use App\Models\Location;
use App\Models\House;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

try {
    echo "Starting restoration...\n";

    $hasTenantIdInTenants = Schema::hasColumn('tenants', 'tenant_id');

    User::truncate();
    House::truncate();
    Location::truncate();
    Tenant::truncate();

    $password = Hash::make('password');

    User::create([
        'name' => 'Admin User',
        'email' => 'admin@luxehomes.com',
        'password' => $password,
        'role' => 'admin',
        'is_suspended' => false,
    ]);

    User::create([
        'name' => 'Silas Wahome',
        'email' => 'silaswahomeg@gmail.com',
        'password' => $password,
        'role' => 'admin',
        'is_suspended' => false,
    ]);

    echo "Created users.\n";

    $demoAgency = Tenant::create([
        'first_name' => 'Demo',
        'last_name' => 'Tenant',
        'email' => 'demo@luxenet.co.ke',
        'password' => $password,
        'lease_provider' => 'Agency',
    ]);
    if ($hasTenantIdInTenants) {
        $demoAgency->update(['tenant_id' => $demoAgency->id]); 
    }

    echo "Created Demo Agency Tenant.\n";

    $location = Location::create([
        'name' => 'Default Location',
        'tenant_id' => $demoAgency->id
    ]);

    $house = House::create([
        'house_number' => 'H-100',
        'location_id' => $location->id,
        'status' => 'vacant',
        'tenant_id' => $demoAgency->id,
        'type' => 'Apartment',
        'rent' => 15000.00
    ]);

    echo "Created Location and House.\n";

    $tenants = [
        [
            'first_name' => 'Godwin',
            'last_name' => 'Jasta',
            'email' => 'godwin@jastaproperties.com',
            'phone' => '0772770885',
            'lease_provider' => 'Property Owner',
        ],
        [
            'first_name' => 'Silas',
            'last_name' => 'Gichuhi',
            'email' => 'silas@gichuhi.com',
            'phone' => '0796230626',
            'lease_provider' => 'Property Owner',
        ],
        [
            'first_name' => 'Patricia',
            'last_name' => 'Mbalwa',
            'email' => 'patricia@jastaproperties.com',
            'phone' => '0772868479',
            'lease_provider' => 'Property Owner',
        ]
    ];

    foreach ($tenants as $data) {
        $t = Tenant::create(array_merge($data, [
            'password' => $password,
            'house_id' => $house->id
        ]));
        
        if ($hasTenantIdInTenants) {
            $t->update(['tenant_id' => $demoAgency->id]);
        }
    }

    echo "Restoration Complete. Passwords are 'password'.\n";
    file_put_contents('restore_error.log', 'Success');
} catch (\Exception $e) {
    file_put_contents('restore_error.log', $e->getMessage() . "\n" . $e->getTraceAsString());
    echo "Failed.\n";
}
