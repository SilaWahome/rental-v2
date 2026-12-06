<?php

namespace App\Filament\Resources\Houses\Pages;

use App\Filament\Resources\Houses\ForSaleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListForSale extends ListRecords
{
    protected static string $resource = ForSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
