<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RentCollectionChart extends ChartWidget
{
    protected ?string $heading = 'Rent Collection (Current Year)';
    protected static ?int $sort = 2; // Display after StatsOverview

    protected function getData(): array
    {
        $payments = \App\Models\Payment::whereYear('created_at', date('Y'))->get();
        
        $monthlyTotals = [];
        
        foreach ($payments as $payment) {
            $month = $payment->created_at->format('n'); // 1-12
            if (!isset($monthlyTotals[$month])) {
                $monthlyTotals[$month] = 0;
            }
            $monthlyTotals[$month] += $payment->amount;
        }

        $data = [];
        $labels = [];

        // Loop through all 12 months
        for ($month = 1; $month <= 12; $month++) {
            $date = \Carbon\Carbon::create(date('Y'), $month, 1);
            $labels[] = $date->format('M'); // Jan, Feb, Mar...
            
            // If we have payments for this month, use the total, otherwise 0
            $data[] = isset($monthlyTotals[$month]) ? $monthlyTotals[$month] : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Rent Collected (USh)',
                    'data' => $data,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(74, 222, 128, 0.2)', // green-400 with opacity
                    'borderColor' => 'rgb(34, 197, 94)', // green-500
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
