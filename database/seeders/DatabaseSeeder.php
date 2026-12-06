<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use App\Models\House;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Run Comprehensive Data Seeder (houses, tenants, payments, etc.)
        $this->call(ComprehensiveDataSeeder::class);

        // 2. Ensure Client and its corresponding Admin User exists
        \App\Models\Client::updateOrCreate(
            ['email' => 'silaswahomeg@gmail.com'],
            [
                'id' => 'luxe-homes',
                'name' => 'Luxe Homes',
                'first_name' => 'Silas',
                'last_name' => 'Gichuhi',
                'password' => 'Threatmatrix254#',
                'country' => 'Kenyan',
                'primary_color' => '#d4af37',
            ]
        );

        // 3. Ensure Demo Resident demo@luxehomes.com exists
        // Find a house to assign the demo resident to
        $house = House::first();
        if ($house) {
            Tenant::updateOrCreate(
                ['email' => 'demo@luxehomes.com'],
                [
                    'first_name' => 'Demo',
                    'last_name' => 'Tenant',
                    'phone' => '0712345678',
                    'id_number' => 'DEMO-123456',
                    'house_id' => $house->id,
                    'password' => Hash::make('password123'),
                    'date_admitted' => now()->subMonths(1)->toDateTimeString(),
                    'lease_provider' => 'Property Owner',
                ]
            );
        }
    }
}
