<?php

namespace App\Filament\Tenant\Resources\ContactsResource\Pages;

use App\Filament\Tenant\Resources\ContactsResource;
use Filament\Resources\Pages\ListRecords;

class ListContacts extends ListRecords
{
    protected static string $resource = ContactsResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
