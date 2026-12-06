<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\House;
use App\Models\Location;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ComprehensiveDataSeeder extends Seeder
{
    public function run(): void
    {
        // Clear all relevant tables
        DB::statement('DELETE FROM payments');
        DB::statement('DELETE FROM invoices');
        DB::statement('DELETE FROM tenants');
        DB::statement('DELETE FROM houses');

        $locations = Location::all();
        if ($locations->isEmpty()) {
            $locations = collect([Location::create(['name' => 'Luxe Heights']), Location::create(['name' => 'Pearl Marina'])]);
        }

        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $currentMonthIndex = Carbon::now()->month - 1;

        for ($i = 1; $i <= 20; $i++) {
            $location = $locations->random();
            
            // 1. Create House
            $isVacant = ($i <= 6); // First 6 houses are vacant
            
            $house = House::create([
                'location_id' => $location->id,
                'house_number' => 'LUXE-' . (100 + $i),
                'type' => collect(['Penthouse', 'Luxury Suite', 'Garden Apartment', 'Studio Deluxe'])->random(),
                'rent' => rand(800000, 4500000), // USH
                'status' => $isVacant ? 'vacant' : 'occupied',
                'description' => 'A premium living experience with state-of-the-art amenities.'
            ]);

            if ($isVacant) continue;

            // 2. Create Tenant
            $firstName = collect(['John', 'Jane', 'Michael', 'Sarah', 'David', 'Emily', 'James', 'Jessica', 'William', 'Olivia'])->random();
            $lastName = collect(['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'])->random();

            $tenant = Tenant::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => strtolower($firstName) . '.' . strtolower($lastName) . $i . '@luxehomes.com',
                'phone' => '07' . rand(70000000, 79999999),
                'id_number' => 'UG-' . strtoupper(\Illuminate\Support\Str::random(10)),
                'house_id' => $house->id,
                'password' => Hash::make('password123'),
                'date_admitted' => Carbon::now()->subMonths(rand(3, 12))->startOfMonth()->toDateTimeString(),
                'lease_provider' => collect(['Agency', 'Property Owner'])->random()
            ]);

            // 3. Create Invoices for last 3 months
            for ($m = 2; $m >= 0; $m--) {
                $monthIndex = ($currentMonthIndex - $m + 12) % 12;
                $year = Carbon::now()->year;
                if ($currentMonthIndex - $m < 0) $year--;

                $status = collect(['paid', 'unpaid', 'partial'])->random();
                if ($m > 0) $status = 'paid'; // Older invoices are usually paid in sample data

                $invoice = Invoice::create([
                    'tenant_id' => $tenant->id,
                    'month' => $months[$monthIndex],
                    'year' => (string)$year,
                    'amount' => $house->rent,
                    'status' => $status
                ]);

                // 4. Create Payments for paid/partial invoices
                if ($status === 'paid') {
                    Payment::create([
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->amount,
                        'payment_method' => collect(['M-Pesa', 'Airtel Money', 'Bank Transfer', 'MTN MoMo'])->random(),
                        'reference' => strtoupper(\Illuminate\Support\Str::random(10))
                    ]);
                } elseif ($status === 'partial') {
                    $paidAmount = $invoice->amount * 0.6;
                    Payment::create([
                        'invoice_id' => $invoice->id,
                        'amount' => $paidAmount,
                        'payment_method' => collect(['M-Pesa', 'Airtel Money', 'Bank Transfer', 'MTN MoMo'])->random(),
                        'reference' => strtoupper(\Illuminate\Support\Str::random(10))
                    ]);
                }
            }
        }
    }
}
