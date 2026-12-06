<?php

namespace App\Filament\Tenant\Resources\HouseResource\Pages;

use App\Filament\Tenant\Resources\HouseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHouse extends CreateRecord
{
    protected static string $resource = HouseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Force associate the house with the logged-in host (tenant)
        $data['tenant_id'] = auth('tenant')->id();

        // Generate the house number automatically from the location
        $location = \App\Models\Location::find($data['location_id']);
        if ($location) {
            // Derive prefix (e.g., "Kulambiro-Kampala" -> "KUL")
            $firstWord = explode('-', $location->name)[0];
            $firstWord = explode(' ', $firstWord)[0];
            $prefix = strtoupper(substr($firstWord, 0, 3));

            // Find the next available number for this location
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
