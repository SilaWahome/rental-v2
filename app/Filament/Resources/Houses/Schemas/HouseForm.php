<?php

namespace App\Filament\Resources\Houses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('location_id')
                    ->relationship('location', 'name')
                    ->required()
                    ->native(false),
                TextInput::make('house_number')
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\EditRecord),
                \Filament\Forms\Components\Select::make('property_category')
                    ->label('Property Category')
                    ->options([
                        'residential' => 'Residential House / Apartment',
                        'shop' => 'Commercial Shop / Retail Unit',
                        'airbnb' => 'Airbnb / Short-Stay',
                        'hotel' => 'Hotel Room / Suite',
                    ])
                    ->default('residential')
                    ->required()
                    ->live()
                    ->native(false),
                TextInput::make('shop_name')
                    ->label('Shop / Business Name')
                    ->visible(fn ($get) => $get('property_category') === 'shop'),
                TextInput::make('floor_area_sqm')
                    ->label('Floor Area (sqm)')
                    ->numeric()
                    ->visible(fn ($get) => $get('property_category') === 'shop'),
                TextInput::make('type')
                    ->required(),
                TextInput::make('rent')
                    ->required(fn ($get) => !$get('is_selling'))
                    ->numeric()
                    ->prefix('USh')
                    ->helperText('Required for rental units'),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'vacant' => 'Vacant',
                        'occupied' => 'Occupied',
                        'booked' => 'Booked',
                    ])
                    ->required()
                    ->default('vacant')
                    ->disabled(fn ($record) => $record?->exists && $record->tenants()->exists())
                    ->helperText(fn ($record) => ($record?->exists && $record->tenants()->exists()) ? 'Status is managed automatically because of active tenants.' : null)
                    ->dehydrated(),
                FileUpload::make('image')
                    ->label('Thumbnail (Main Image)')
                    ->image()
                    ->directory('houses')
                    ->maxSize(10240),
                FileUpload::make('gallery')
                    ->label('Property Gallery (Max 5 images)')
                    ->image()
                    ->multiple()
                    ->maxFiles(5)
                    ->reorderable()
                    ->directory('houses/gallery')
                    ->maxSize(10240),
                TextInput::make('description'),
                \Filament\Forms\Components\Toggle::make('is_airbnb')
                    ->label('Is Airbnb?')
                    ->default(false),
                \Filament\Forms\Components\Toggle::make('is_hotel')
                    ->label('Is Hotel Room?')
                    ->default(false),
                \Filament\Forms\Components\Toggle::make('is_selling')
                    ->label('Mark for Sale?')
                    ->default(false)
                    ->live(),
                \Filament\Forms\Components\Select::make('sale_currency')
                    ->label('Sale Currency')
                    ->options([
                        'USh' => 'Ugandan Shilling (USh)',
                        'USD' => 'US Dollar ($)',
                    ])
                    ->required(fn ($get) => $get('is_selling'))
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('is_selling'))
                    ->default('USh')
                    ->live(),
                TextInput::make('sale_price')
                    ->label('Sale Price')
                    ->numeric()
                    ->prefix(fn ($get) => $get('sale_currency') ?? 'USh')
                    ->required(fn ($get) => $get('is_selling'))
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('is_selling')),
            ]);
    }
}
