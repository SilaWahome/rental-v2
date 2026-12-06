<?php

namespace App\Filament\Saas\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SaasStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalClients = \App\Models\Client::count();
        $monthlyRevenue = $totalClients * 500000;
        $totalHosts = \App\Models\Tenant::count();

        return [
            Stat::make('Total Organizations', $totalClients)
                ->description('Total SaaS Clients')
                ->descriptionIcon('heroicon-m-building-office')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('primary'),
            Stat::make('Registered Hosts', $totalHosts)
                ->description('Total signed up property/airbnb owners')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Estimated Monthly Revenue', 'UGX ' . number_format($monthlyRevenue))
                ->description('Total collected across all organizations')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}
