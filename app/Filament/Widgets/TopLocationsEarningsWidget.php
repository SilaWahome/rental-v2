<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

use App\Models\Location;
use Filament\Tables\Columns\TextColumn;

class TopLocationsEarningsWidget extends TableWidget
{
    protected static ?string $heading = 'Top Locations by Revenue';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Location::query()
                    ->select('locations.*')
                    ->selectRaw('(
                        SELECT COALESCE(SUM(payments.amount), 0)
                        FROM payments
                        INNER JOIN invoices ON payments.invoice_id = invoices.id
                        INNER JOIN tenants ON invoices.tenant_id = tenants.id
                        INNER JOIN houses ON tenants.house_id = houses.id
                        WHERE houses.location_id = locations.id
                    ) as total_revenue')
            )
            ->defaultSort('total_revenue', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Location Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('houses_count')
                    ->label('Total Houses')
                    ->counts('houses')
                    ->sortable(),
                TextColumn::make('total_revenue')
                    ->label('Total Revenue Generated')
                    ->money('bdt') // Replaced with custom formatting below to match USh
                    ->formatStateUsing(fn ($state) => (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format((float)$state, 2))
                    ->sortable(),
            ]);
    }
}
