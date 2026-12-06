<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-monthly-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically generate unpaid invoices for all tenants for the upcoming month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Invoices are usually generated on the 20th for the NEXT month
        $targetDate = now()->addMonth();
        $month = $targetDate->format('m');
        $year = $targetDate->format('Y');
        $monthName = $targetDate->format('F');

        $this->info("Generating invoices for {$monthName} {$year}...");

        $tenants = Tenant::whereNotNull('house_id')->get();
        $count = 0;

        foreach ($tenants as $tenant) {
            $house = $tenant->house;
            
            if (!$house) {
                continue;
            }

            // Check if invoice already exists
            $exists = Invoice::where('tenant_id', $tenant->id)
                ->where('month', $month)
                ->where('year', $year)
                ->exists();

            if (!$exists) {
                Invoice::create([
                    'tenant_id' => $tenant->id,
                    'month' => $month,
                    'year' => $year,
                    'amount' => $house->rent,
                    'status' => 'unpaid',
                ]);
                $count++;
            }
        }

        $this->info("Successfully generated {$count} invoices.");
    }
}
