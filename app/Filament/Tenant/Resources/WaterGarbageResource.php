<?php

namespace App\Filament\Tenant\Resources;

use App\Models\WaterGarbage;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Contracts\Support\Htmlable;

class WaterGarbageResource extends Resource
{
    protected static ?string $model = WaterGarbage::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Utilities';

    protected static ?string $modelLabel = 'Utility';

    protected static ?string $pluralModelLabel = 'Utilities';

    protected static ?string $slug = 'utilities';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('month')->searchable(),
                TextColumn::make('year')->searchable(),
                TextColumn::make('water_start_units')->label('Start Units')->numeric(),
                TextColumn::make('water_end_units')->label('End Units')->numeric(),
                TextColumn::make('water_rate')
                    ->label('Rate')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('garbage_fee')
                    ->label('Garbage Fee')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('month')
                    ->options([
                        'January' => 'January', 'February' => 'February', 'March' => 'March',
                        'April' => 'April', 'May' => 'May', 'June' => 'June',
                        'July' => 'July', 'August' => 'August', 'September' => 'September',
                        'October' => 'October', 'November' => 'November', 'December' => 'December',
                    ]),
                SelectFilter::make('year')
                    ->options(function () {
                        $years = \App\Models\WaterGarbage::query()
                            ->distinct()
                            ->pluck('year', 'year')
                            ->toArray();
                        ksort($years);
                        return $years;
                    }),
                SelectFilter::make('utility_type')
                    ->label('Utility')
                    ->options([
                        'water' => 'Water',
                        'garbage' => 'Garbage',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['value'] === 'water') {
                            $query->where('water_end_units', '>', \DB::raw('water_start_units'));
                        } elseif ($data['value'] === 'garbage') {
                            $query->where('garbage_fee', '>', 0);
                        }
                    }),
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->actions([])
            ->bulkActions([]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('tenant_id', auth('tenant')->id());
    }
    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Tenant\Resources\WaterGarbageResource\Pages\ListWaterGarbages::route('/'),
        ];
    }
    
    public static function canCreate(): bool
    {
        return false;
    }
}