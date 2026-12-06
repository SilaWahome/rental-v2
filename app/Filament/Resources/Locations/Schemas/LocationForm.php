<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                \Filament\Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('locations')
                    ->maxSize(10240),
                \Filament\Forms\Components\CheckboxList::make('amenities')
                    ->options([
                        'wifi' => 'WiFi',
                        'security' => 'Security',
                        'school' => 'School',
                        'church' => 'Church',
                        'shopping' => 'Shopping Centre',
                    ])
                    ->columns(2)
                    ->gridDirection('vertical'),
            ]);
    }
}
