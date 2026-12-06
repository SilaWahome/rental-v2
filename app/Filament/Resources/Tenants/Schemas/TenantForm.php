<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('login_link')
                    ->label('Personal Login Link')
                    ->helperText('Copy and share this unique link with the tenant for secure login.')
                    ->dehydrated(false)
                    ->hidden(fn ($record) => ! $record)
                    ->formatStateUsing(fn ($record) => $record ? route('tenant.link', ['tenant' => $record->uuid]) : null)
                    ->suffixAction(\Filament\Forms\Components\TextInput\Actions\CopyAction::make())
                    ->prefixIcon('heroicon-m-link'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('id_number'),
                \Filament\Forms\Components\Select::make('house_id')
                    ->relationship('house', 'house_number')
                    ->native(false),
                \Filament\Forms\Components\DatePicker::make('date_admitted')
                    ->label('Date Admitted')
                    ->native(false),
                \Filament\Forms\Components\Select::make('lease_provider')
                    ->label('Lease Agreement From')
                    ->options([
                        'Agency' => 'Agency',
                        'Property Owner' => 'Property Owner',
                    ])
                    ->default('Agency')
                    ->required()
                    ->native(false),
                \Filament\Forms\Components\FileUpload::make('photo')
                    ->image()
                    ->avatar()
                    ->maxSize(1024)
                    ->directory('tenant-photos')
                    ->disk('public')
                    ->visibility('public')
                    ->label('Photo / Passport'),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                \Filament\Schemas\Components\Section::make('Next of Kin Details')
                    ->description('Details of the persons to contact in case of emergency.')
                    ->schema([
                        TextInput::make('next_of_kin_name')
                            ->label('Names')
                            ->placeholder('e.g. John Doe'),
                        TextInput::make('next_of_kin_id')
                            ->label('ID Number')
                            ->placeholder('National ID / Passport Number'),
                        TextInput::make('next_of_kin_phone')
                            ->label('Phone Number')
                            ->tel(),
                        TextInput::make('next_of_kin_residence')
                            ->label('Residence')
                            ->placeholder('Current residential area'),
                    ])->columns(2),
            ]);
    }
}
