<?php

namespace App\Filament\Tenant\Resources\Invoices\Pages;

use App\Filament\Tenant\Resources\Invoices\InvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;
}
