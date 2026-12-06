<?php

namespace App\Filament\Resources\WaterGarbages\Pages;

use App\Filament\Resources\WaterGarbages\WaterGarbageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageWaterGarbages extends ManageRecords
{
    protected static string $resource = WaterGarbageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
