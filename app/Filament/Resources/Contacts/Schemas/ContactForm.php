<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(100),

                Select::make('location_id')
                    ->label('Location')
                    ->relationship('location', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->hint('Leave empty for all locations'),

                Select::make('role')
                    ->label('Role')
                    ->options([
                        'Plumber'     => 'Plumber',
                        'Caretaker'   => 'Caretaker',
                        'Electrician' => 'Electrician',
                        'Security'    => 'Security',
                        'Cleaner'     => 'Cleaner',
                        'Other'       => 'Other',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('phone')
                    ->label('Phone / Contact')
                    ->tel()
                    ->required(),

                TextInput::make('availability')
                    ->label('Availability')
                    ->placeholder('e.g. Mon–Fri 8am–5pm, 24/7')
                    ->nullable(),
            ]);
    }
}
