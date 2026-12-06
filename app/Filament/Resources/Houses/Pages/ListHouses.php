<?php

namespace App\Filament\Resources\Houses\Pages;

use App\Filament\Resources\Houses\HouseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHouses extends ListRecords
{
    protected static string $resource = HouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('generate_units')
                ->label('Generate Units')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\Select::make('location_id')
                        ->relationship('location', 'name')
                        ->required()
                        ->searchable()
                        ->native(false),
                    \Filament\Forms\Components\TextInput::make('num_units')
                        ->label('Number of Units')
                        ->required()
                        ->numeric()
                        ->default(15)
                        ->minValue(1),
                    \Filament\Forms\Components\TextInput::make('type')
                        ->required()
                        ->default('Apartment'),
                    \Filament\Forms\Components\TextInput::make('rent')
                        ->required()
                        ->numeric()
                        ->prefix('USh'),
                    \Filament\Forms\Components\Select::make('status')
                        ->options([
                            'vacant' => 'Vacant',
                            'occupied' => 'Occupied',
                            'booked' => 'Booked',
                        ])
                        ->required()
                        ->default('vacant'),
                    \Filament\Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('houses')
                        ->maxSize(10240),
                ])
                ->action(function (array $data): void {
                    $location = \App\Models\Location::find($data['location_id']);
                    if (!$location) return;

                    // Derive prefix (e.g., "Kulambiro-Kampala" -> "KUL")
                    $firstWord = explode('-', $location->name)[0];
                    $firstWord = explode(' ', $firstWord)[0];
                    $prefix = strtoupper(substr($firstWord, 0, 3));

                    for ($i = 1; $i <= $data['num_units']; $i++) {
                        $houseNumber = $prefix . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                        
                        // Check if house number already exists
                        while (\App\Models\House::where('house_number', $houseNumber)->exists()) {
                            $i++;
                            $houseNumber = $prefix . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                        }

                        \App\Models\House::create([
                            'location_id' => $data['location_id'],
                            'house_number' => $houseNumber,
                            'type' => $data['type'],
                            'rent' => $data['rent'],
                            'status' => $data['status'],
                            'image' => $data['image'] ?? null,
                        ]);
                    }

                    \Filament\Notifications\Notification::make()
                        ->title($data['num_units'] . ' units generated for ' . $location->name)
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
