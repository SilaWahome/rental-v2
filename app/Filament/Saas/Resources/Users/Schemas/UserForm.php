<?php

namespace App\Filament\Saas\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => \Illuminate\Support\Facades\Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->maxLength(255),
                \Filament\Forms\Components\Select::make('role')
                    ->options([
                        'Superadmin' => 'Superadmin',
                        'Admin' => 'Admin',
                        'Staff' => 'Staff',
                    ])
                    ->required()
                    ->native(false),
                \Filament\Forms\Components\Toggle::make('is_suspended')
                    ->label('Suspended')
                    ->default(false),
                \Filament\Forms\Components\DateTimePicker::make('active_until')
                    ->label('Active Until (Validity)')
                    ->helperText('Leave blank for unlimited validity.'),
            ]);

    }
}
