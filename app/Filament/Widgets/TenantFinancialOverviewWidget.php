<?php

namespace App\Filament\Widgets;

use App\Models\Tenant;
use App\Models\WaterGarbage;
use App\Models\Payment;
use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

class TenantFinancialOverviewWidget extends StatsOverviewWidget
{
    public ?Model $record = null; // Can be passed from ViewTenant page

    protected function getStats(): array
    {
        // Fall back to authenticated tenant if no record is passed
        $tenant = $this->record ?: auth('tenant')->user();

        if (!$tenant || !$tenant instanceof Tenant) {
            return [];
        }

        // Calculate Rent + Utilities
        $invoices = Invoice::where('tenant_id', $tenant->id)->get();
        $totalInvoicedRent = $invoices->sum('amount');
        
        $totalUtilities = WaterGarbage::where('tenant_id', $tenant->id)->sum('total_amount');
        $totalInvoiced = $totalInvoicedRent + $totalUtilities;

        // Calculate Paid
        $totalPaid = Payment::where('tenant_id', $tenant->id)->sum('amount');

        // Arrears balance
        $arrearsBreakdown = $tenant->getArrearsBreakdown();
        $balance = $arrearsBreakdown->sum('balance');

        // Overpayment balance
        $overpayment = $tenant->getOverpaymentBalance();

        return [
            Stat::make('Total Invoiced', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($totalInvoiced, 2))
                ->description('Rent + Utilities (Lifetime)')
                ->descriptionIcon('heroicon-m-document-text'),
            Stat::make('Total Paid', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($totalPaid, 2))
                ->description('Lifetime payments processed')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            Stat::make('Outstanding Arrears', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($balance, 2))
                ->description('Unpaid / partially paid months')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($balance > 0 ? 'danger' : 'success'),
            Stat::make('Overpayment Credit', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($overpayment, 2))
                ->description('Excess unallocated credit')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color($overpayment > 0 ? 'info' : 'gray'),
        ];
    }
}
