<?php

namespace App\Filament\Tenant\Resources;

use App\Filament\Tenant\Resources\HouseResource\Pages\CreateHouse;
use App\Filament\Tenant\Resources\HouseResource\Pages\EditHouse;
use App\Filament\Tenant\Resources\HouseResource\Pages\ListHouses;
use App\Filament\Resources\Houses\Schemas\HouseForm;
use App\Filament\Resources\Houses\Tables\HousesTable;
use App\Models\House;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HouseResource extends Resource
{
    protected static ?string $model = House::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationLabel = 'My Properties';
    
    protected static ?string $pluralLabel = 'My Properties';
    
    protected static ?string $slug = 'properties';

    protected static ?string $recordTitleAttribute = 'house_number';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('tenant_id', auth('tenant')->id());
    }

    public static function form(Schema $schema): Schema
    {
        return HouseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HousesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHouses::route('/'),
            'create' => CreateHouse::route('/create'),
            'edit' => EditHouse::route('/{record}/edit'),
        ];
    }
}
