<?php

namespace App\Filament\Resources\Houses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HousesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('location.name')
                    ->label('Location')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('house_number')
                    ->label('Unit #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->searchable(),
                TextColumn::make('rent')
                    ->label('Price / Rate')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->is_selling) {
                            return 'Sale: USh ' . number_format((float)$record->sale_price, 2);
                        }
                        return 'USh ' . number_format((float)$state, 2) . ($record->is_airbnb ? ' / night' : ' / month');
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->icon(fn (string $state) => view('filament.status-dot', ['state' => $state]))
                    ->color(fn (string $state): string => match ($state) {
                        'vacant' => 'success',
                        'occupied' => 'danger',
                        'booked' => 'info',
                        default => 'gray',
                    })
                    ->searchable(),
                ImageColumn::make('image')
                    ->circular()
                    ->getStateUsing(fn ($record) => $record->image ?: $record->location?->image),
                TextColumn::make('description')
                    ->limit(30)
                    ->searchable(),
                \Filament\Tables\Columns\IconColumn::make('is_airbnb')
                    ->boolean()
                    ->label('Airbnb'),
                \Filament\Tables\Columns\IconColumn::make('is_selling')
                    ->boolean()
                    ->label('For Sale'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('change_location')
                        ->label('Change Location')
                        ->icon('heroicon-o-map-pin')
                        ->form([
                            Select::make('location_id')
                                ->label('New Location')
                                ->relationship('location', 'name')
                                ->required()
                                ->searchable()
                                ->preload(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data): void {
                            $records->each(function ($record) use ($data) {
                                $record->update(['location_id' => $data['location_id']]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
