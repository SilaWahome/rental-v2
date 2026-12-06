<?php

namespace App\Filament\Resources\Tenants\Pages;

use App\Filament\Resources\Tenants\TenantResource;
use Filament\Resources\Pages\ViewRecord;

class ViewTenant extends ViewRecord
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('download_id_card')
                ->label('Download ID (PDF)')
                ->icon('heroicon-o-identification')
                ->color('info')
                ->action(function () {
                    $record = $this->getRecord();
                    $settings = \App\Models\Setting::first();
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.tenant-card', [
                        'tenant' => $record,
                        'settings' => $settings,
                    ]);
                    // Set paper size to A5 for the card
                    $pdf->setPaper('a5', 'portrait');
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->stream();
                    }, "LUXEHOMES_ID_{$record->first_name}_{$record->last_name}.pdf");
                }),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\TenantFinancialOverviewWidget::class,
            \App\Filament\Widgets\TenantArrearsWidget::class,
            \App\Filament\Widgets\TenantLedgerWidget::class,
        ];
    }
}
