<?php

namespace App\Filament\Resources\Houses\Pages;

use App\Filament\Resources\Houses\ForSaleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateForSale extends CreateRecord
{
    protected static string $resource = ForSaleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['is_selling'] = true;
        
        $location = \App\Models\Location::find($data['location_id']);
        if ($location) {
            $firstWord = explode('-', $location->name)[0];
            $firstWord = explode(' ', $firstWord)[0];
            $prefix = strtoupper(substr($firstWord, 0, 3));

            $lastHouse = \App\Models\House::where('location_id', $data['location_id'])
                ->where('house_number', 'LIKE', $prefix . '-%')
                ->orderBy('house_number', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastHouse) {
                $lastNumber = (int) substr($lastHouse->house_number, strlen($prefix) + 1);
                $nextNumber = $lastNumber + 1;
            }

            $data['house_number'] = $prefix . '-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
        }

        return $data;
    }
}
