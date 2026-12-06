<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\House;
use App\Models\Location;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = Location::all();
        if ($locations->isEmpty()) {
            $locations = collect([Location::create(['name' => 'Primary Location'])]);
        }

        for ($i = 1; $i <= 20; $i++) {
            $location = $locations->random();
            $name = "Client " . Str::random(5);
            
            // Create a house for each tenant
            $house = House::create([
                'location_id' => $location->id,
                'house_number' => 'U-' . strtoupper(Str::random(4)) . '-' . (1000 + $i),
                'type' => collect(['Studio', '1BR', '2BR', '3BR', 'Luxury'])->random(),
                'rent' => rand(500000, 3000000), // USH values
                'status' => 'Occupied',
                'description' => 'Automatically generated sample house.'
            ]);

            Tenant::create([
                'name' => 'Sample Tenant ' . $i . ' (' . Str::random(3) . ')',
                'email' => 'tenant' . $i . '_' . uniqid() . '@example.com',
                'phone' => '07' . rand(70000000, 79999999),
                'id_number' => 'UG-' . strtoupper(Str::random(8)),
                'id_number' => 'ID-' . uniqid(),
                'house_id' => $house->id,
                'password' => Hash::make('password123'),
                'date_admitted' => now()->subDays(rand(1, 100))->toDateTimeString(),
                'lease_provider' => collect(['Agency', 'Owner'])->random()
            ]);
        }
    }
}
