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
        $iotechGross = (float) \App\Models\IotechTransaction::where('status', 'completed')->sum('gross_amount');
        $platformFees = (float) \App\Models\IotechTransaction::where('status', 'completed')->sum('platform_fee');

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
            Stat::make('10% Platform Fee Revenue', 'UGX ' . number_format($platformFees, 2))
                ->description('From UGX ' . number_format($iotechGross, 2) . ' ioTec volume')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}
