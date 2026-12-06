<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Invoice;
use App\Models\WaterGarbage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestInvoicesTable extends TableWidget
{
    protected static ?string $heading = 'Your Invoices';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Invoice::where('tenant_id', auth('tenant')->id())
            )
            ->columns([
                TextColumn::make('month')
                    ->searchable(),
                TextColumn::make('year')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Rent Amount')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->sortable(),
                TextColumn::make('utilities_amount')
                    ->label('Utilities')
                    ->getStateUsing(function (Invoice $record) {
                        $utilities = WaterGarbage::where('tenant_id', $record->tenant_id)
                            ->where('month', $record->month)
                            ->where('year', $record->year)
                            ->first();
                        return $utilities?->total_amount ?? 0;
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->getStateUsing(function (Invoice $record) {
                        $utilities = WaterGarbage::where('tenant_id', $record->tenant_id)
                            ->where('month', $record->month)
                            ->where('year', $record->year)
                            ->first();
                        return $record->amount + ($utilities?->total_amount ?? 0);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->weight('bold'),
                TextColumn::make('status')
                    ->icon(fn (string $state) => view('filament.status-dot', ['state' => $state]))
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(50),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
