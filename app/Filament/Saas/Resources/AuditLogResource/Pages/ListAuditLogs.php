<?php

namespace App\Filament\Saas\Resources\AuditLogResource\Pages;

use App\Filament\Saas\Resources\AuditLogResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditLogs extends ListRecords
{
    protected static string $resource = AuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
