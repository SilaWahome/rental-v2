<?php

namespace App\Filament\Resources\Houses\Pages;

use App\Filament\Resources\Houses\ForSaleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditForSale extends EditRecord
{
    protected static string $resource = ForSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
