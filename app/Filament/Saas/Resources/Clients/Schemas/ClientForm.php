<?php

namespace App\Filament\Saas\Resources\Clients\Schemas;

use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Organization Name')
                    ->required()
                    ->placeholder('e.g. uganda Properties')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, \Filament\Schemas\Components\Utilities\Set $set) => $set('id', \Illuminate\Support\Str::slug($state))),
                \Filament\Forms\Components\TextInput::make('id')
                    ->label('Tenant ID (Subdomain Slug)')
                    ->required()
                    ->alphaDash() // Ensures only letters, numbers, and dashes
                    ->unique(ignorable: fn ($record) => $record)
                    ->placeholder('e.g. jasta')
                    ->helperText('Only letters, numbers, and dashes. This will create: id.housing.luxenetworks.co.ke and id.localhost'),
                \Filament\Forms\Components\Select::make('country')
                    ->label('Country')
                    ->options([
                        'Kenyan' => 'Kenyan',
                        'Ugandan' => 'Ugandan',
                    ])
                    ->required()
                    ->native(false)
                    ->placeholder('Select property location'),
                \Filament\Forms\Components\TextInput::make('first_name')
                    ->label('First Name (Admin)')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('last_name')
                    ->label('Last Name (Admin)')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('email')
                    ->label('Admin Email')
                    ->email()
                    ->required(),
                \Filament\Forms\Components\TextInput::make('password')
                    ->label('Admin Password')
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Saas\Resources\Clients\Pages\CreateClient)
                    ->dehydrated(fn ($state) => filled($state)),
                \Filament\Forms\Components\TextInput::make('primary_color')
                    ->label('Primary Theme Color')
                    ->placeholder('#f97316')
                    ->regex('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/')
                    ->helperText('Hex color code (e.g., #3490dc). Defaults to Orange.'),
                \Filament\Forms\Components\FileUpload::make('logo')
                    ->label('Company Logo')
                    ->directory('client-logos')
                    ->image()
                    ->imageEditor(),
                \Filament\Forms\Components\FileUpload::make('favicon')
                    ->label('Favicon')
                    ->directory('client-logos')
                    ->image()
                    ->imageEditor(),
            ]);
    }
}
