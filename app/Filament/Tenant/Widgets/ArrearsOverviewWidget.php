<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Invoice;
use App\Models\WaterGarbage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class ArrearsOverviewWidget extends TableWidget
{
    protected static ?string $heading = 'Arrears & Outstanding Debts';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        // Only show if the logged-in tenant actually has outstanding balances
        $tenant = auth('tenant')->user();
        if (!$tenant || !method_exists($tenant, 'getArrearsBreakdown')) {
            return false;
        }
        return $tenant->getArrearsBreakdown()->count() > 0;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Invoice::where('tenant_id', auth('tenant')->id())
                    ->whereIn('status', ['unpaid', 'partial'])
            )
            ->columns([
                TextColumn::make('month')
                    ->label('Month')
                    ->weight('bold'),
                TextColumn::make('year')
                    ->label('Year'),
                TextColumn::make('amount')
                    ->label('Expected Rent')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('utilities_amount')
                    ->label('Utilities')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->getUtilities()?->total_amount ?? 0;
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Invoiced')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('gray'),
                TextColumn::make('paid')
                    ->label('Paid')
                    ->getStateUsing(fn (Invoice $record) => $record->total_paid)
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('success'),
                TextColumn::make('balance')
                    ->label('Arrears Balance')
                    ->getStateUsing(function (Invoice $record) {
                        $totalPaid = $record->total_paid;
                        $totalDue = $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                        return max(0, $totalDue - $totalPaid);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->color('danger')
                    ->weight('bold'),
            ])
            ->defaultSort('created_at', 'asc') // Oldest first to show arrears chronologically
            ->paginated(false);
    }
}
