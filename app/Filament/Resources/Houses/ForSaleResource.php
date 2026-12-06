<?php

namespace App\Filament\Resources\Houses;

use App\Filament\Resources\Houses\Pages\CreateForSale;
use App\Filament\Resources\Houses\Pages\EditForSale;
use App\Filament\Resources\Houses\Pages\ListForSale;
use App\Filament\Resources\Houses\Schemas\HouseForm;
use App\Filament\Resources\Houses\Tables\HousesTable;
use App\Models\House;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ForSaleResource extends Resource
{
    protected static ?string $model = House::class;

    protected static ?string $navigationLabel = 'For Sale';
    
    protected static ?string $pluralLabel = 'Properties for Sale';
    
    protected static ?string $slug = 'for-sale';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string | UnitEnum | null $navigationGroup = 'Property Management';

    public static function form(Schema $schema): Schema
    {
        return HouseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HousesTable::configure($table)
            ->modifyQueryUsing(fn (Builder $query) => $query->where('is_selling', true));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListForSale::route('/'),
            'create' => CreateForSale::route('/create'),
            'edit' => EditForSale::route('/{record}/edit'),
        ];
    }
}
