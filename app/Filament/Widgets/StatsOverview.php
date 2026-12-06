<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $monthlyCollection = \App\Models\Payment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
            
        $expectedIncome = \App\Models\House::where('status', 'occupied')->sum('rent');

        return [
            Stat::make('Total Houses', \App\Models\House::count())
                ->description('All properties in system')
                ->descriptionIcon('heroicon-m-home')
                ->color('primary'),
            Stat::make('Vacant Houses', \App\Models\House::where('status', 'vacant')->count())
                ->description('Available for rent')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Registered Hosts', \App\Models\Tenant::count())
                ->description('Total signed up property/airbnb owners')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('Expected Income', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($expectedIncome, 2))
                ->description('Per month from occupied houses')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
            Stat::make('Rent Collected', (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format($monthlyCollection, 2))
                ->description(now()->format('F Y') . ' collection')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
