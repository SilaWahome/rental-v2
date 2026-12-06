<?php

namespace App\Filament\Tenant\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget;

class TenantOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $tenant = auth('tenant')->user();
        if (!$tenant) {
            return [];
        }
        $house = $tenant->house;
        
        // Calculate balance (assuming balance is expected - paid)
        $totalInvoiced = $tenant->invoices()->sum('amount');
        $totalPaid = \App\Models\Payment::whereIn('invoice_id', $tenant->invoices()->pluck('id'))->sum('amount');
        $balance = $totalInvoiced - $totalPaid;

        return [
            Stat::make('Current House', $house ? "Unit {$house->house_number}" : 'Not Assigned')
                ->description($house ? $house->location->name : 'N/A')
                ->descriptionIcon('heroicon-m-home'),
            Stat::make('Total Balance', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($balance, 2))
                ->description('Outstanding amount')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($balance > 0 ? 'danger' : 'success'),
            Stat::make('Total Paid', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($totalPaid, 2))
                ->description('Lifetime payments')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}
