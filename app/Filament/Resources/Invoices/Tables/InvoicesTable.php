<?php

namespace App\Filament\Resources\Invoices\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.name')
                    ->label('Tenant Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('month')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('year')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => (\App\Models\Setting::first()?->currency ?: 'USh') . ' ' . number_format((float)$state, 2))
                    ->sortable(),
                TextColumn::make('status')
                    ->icon(fn (string $state) => view('filament.status-dot', ['state' => $state]))
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('month')
                    ->options([
                        '01' => 'January',
                        '02' => 'February',
                        '03' => 'March',
                        '04' => 'April',
                        '05' => 'May',
                        '06' => 'June',
                        '07' => 'July',
                        '08' => 'August',
                        '09' => 'September',
                        '10' => 'October',
                        '11' => 'November',
                        '12' => 'December',
                    ])
                    ->label('Month'),

                \Filament\Tables\Filters\SelectFilter::make('year')
                    ->options(function () {
                        $years = \App\Models\Invoice::query()
                            ->distinct()
                            ->orderByDesc('year')
                            ->pluck('year', 'year')
                            ->toArray();
                        return $years;
                    })
                    ->label('Year'),

                \Filament\Tables\Filters\SelectFilter::make('tenant_id')
                    ->label('Tenant Name')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)

            ->recordActions([
                EditAction::make(),
                Action::make('downloadReceipt')
                    ->label('Receipt')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->visible(fn (\App\Models\Invoice $record) => $record->status === 'paid')
                    ->action(function (\App\Models\Invoice $record) {
                        $settings = \App\Models\Setting::first();
                        $utilities = $record->getUtilities();
                        
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.receipt', [
                            'invoice' => $record,
                            'settings' => $settings,
                            'utilities' => $utilities,
                        ]);

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'Receipt_' . $record->id . '.pdf'
                        );
                    }),
                Action::make('promptIotech')
                    ->label('Prompt MoMo (ioTec)')
                    ->icon('heroicon-o-device-phone-mobile')
                    ->color('warning')
                    ->visible(fn (\App\Models\Invoice $record) => in_array($record->status, ['unpaid', 'partial']))
                    ->form([
                        \Filament\Forms\Components\TextInput::make('phone')
                            ->label('Tenant Mobile Money Number')
                            ->default(fn (\App\Models\Invoice $record) => $record->tenant?->phone)
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('amount')
                            ->label('Amount (UGX)')
                            ->numeric()
                            ->default(function (\App\Models\Invoice $record) {
                                $totalAmt = $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                                $totalPaid = $record->payments()->sum('amount');
                                return max(500, $totalAmt - $totalPaid);
                            })
                            ->required()
                            ->minValue(500),
                    ])
                    ->action(function (\App\Models\Invoice $record, array $data) {
                        $iotech = app(\App\Services\IotechService::class);
                        $amount = (float) $data['amount'];
                        $feeRate = (float) config('services.iotech.platform_fee_rate', 0.10);
                        $fee = round($amount * $feeRate, 2);
                        $ref = 'IOT-' . $record->id . '-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8));

                        $tx = \App\Models\IotechTransaction::create([
                            'reference' => $ref,
                            'client_id' => $record->client_id ?? $record->tenant?->client_id,
                            'tenant_id' => $record->tenant_id,
                            'invoice_id' => $record->id,
                            'payer_phone' => $data['phone'],
                            'payer_name' => $record->tenant?->name,
                            'category' => 'MobileMoney',
                            'gross_amount' => $amount,
                            'platform_fee' => $fee,
                            'net_amount' => round($amount - $fee, 2),
                            'currency' => 'UGX',
                            'status' => 'pending',
                            'initiated_by' => 'admin_prompt',
                        ]);

                        $res = $iotech->initializeCollection([
                            'amount' => $amount,
                            'currency' => 'UGX',
                            'reference' => $ref,
                            'phone' => $data['phone'],
                            'name' => $record->tenant?->name ?? 'Tenant',
                            'note' => "Rent Invoice #{$record->id}",
                        ]);

                        if ($res['success']) {
                            $tx->update(['iotech_transaction_id' => $res['transaction_id'] ?? null]);
                            \Filament\Notifications\Notification::make()
                                ->title('Prompt Sent')
                                ->body("ioTec Mobile Money prompt sent to {$data['phone']} (Ref: {$ref}).")
                                ->success()
                                ->send();
                        } else {
                            $tx->update(['status' => 'failed']);
                            \Filament\Notifications\Notification::make()
                                ->title('Prompt Failed')
                                ->body($res['message'] ?? 'Unable to send prompt.')
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('paymentLink')
                    ->label('PesaPal Link')
                    ->icon('heroicon-o-link')
                    ->color('success')
                    ->visible(fn (\App\Models\Invoice $record) => in_array($record->status, ['unpaid', 'partial']))
                    ->modalHeading(fn (\App\Models\Invoice $record) => "Generate PesaPal Payment Link")
                    ->modalDescription(fn (\App\Models\Invoice $record) => "Generate a secure payment checkout link for {$record->tenant->name} corresponding to their invoice for {$record->month} {$record->year}.")
                    ->form([
                        \Filament\Forms\Components\Select::make('currency')
                            ->label('Select Currency')
                            ->options([
                                'KES' => 'KES',
                                'UGX' => 'UGX',
                                'USD' => 'USD',
                            ])
                            ->default(function () {
                                $curr = strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX');
                                if ($curr === 'USh') return 'UGX';
                                return in_array($curr, ['KES', 'UGX', 'USD']) ? $curr : 'UGX';
                            })
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('amount')
                            ->label('Amount')
                            ->numeric()
                            ->default(function (\App\Models\Invoice $record) {
                                $totalAmt = $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                                $totalPaid = $record->payments()->sum('amount');
                                return max(0, $totalAmt - $totalPaid);
                            })
                            ->required(),
                    ])
                    ->action(function (\App\Models\Invoice $record, array $data) {
                        $isKes = (strtoupper($data['currency']) === 'KES');
                        $route = $isKes ? 'paystack.pay' : 'pesapal.pay';
                        $gateway = $isKes ? 'Paystack' : 'PesaPal';

                        $link = route($route, [
                            'invoice' => $record->id,
                            'currency' => $data['currency'],
                            'amount' => $data['amount'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title("{$gateway} Checkout Link Generated")
                            ->success()
                            ->body("Send this checkout URL to the tenant:\n\n{$link}")
                            ->persistent()
                            ->send();
                    })
            ])
            ->headerActions([
                Action::make('export_report')
                    ->label('Export Report')
                    ->icon('heroicon-o-document-arrow-down')
                    ->form([
                        \Filament\Forms\Components\Select::make('format')
                            ->label('Choose Format')
                            ->options([
                                'excel' => 'Excel (.xlsx)',
                                'pdf' => 'PDF Document (.pdf)',
                            ])
                            ->default('excel')
                            ->required(),
                    ])
                    ->action(function (array $data, \Filament\Tables\Table $table, $livewire) {
                        $records = $livewire->getFilteredTableQuery()->get();
                        
                        if ($records->isEmpty()) {
                            \Filament\Notifications\Notification::make()
                                ->title('No records found for the current filters')
                                ->warning()
                                ->send();
                            return;
                        }

                        $filterData = $livewire->tableFilters;
                        $tenantName = null;
                        if (!empty($filterData['tenant_id']['value'])) {
                            $tenant = \App\Models\Tenant::find($filterData['tenant_id']['value']);
                            if ($tenant) {
                                $tenantName = $tenant->name;
                            }
                        }

                        $dateStr = now()->format('d_m_Y');
                        $baseFileName = $tenantName ? str_replace(' ', '_', $tenantName) . '_' . $dateStr : 'Invoices_' . $dateStr;

                        if ($data['format'] === 'pdf') {
                            $appliedFilters = [];
                            
                            // Map filter technical values to human readable for PDF header
                            if (!empty($filterData['month']['value'])) {
                                $months = [
                                    '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                                    '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                                    '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December',
                                ];
                                $appliedFilters['Billing Month'] = $months[$filterData['month']['value']] ?? $filterData['month']['value'];
                            }
                            
                            if (!empty($filterData['year']['value'])) {
                                $appliedFilters['Billing Year'] = $filterData['year']['value'];
                            }
                            
                            if ($tenantName) {
                                $appliedFilters['Tenant Name'] = $tenantName;
                            }

                            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoices-pdf', [
                                'records' => $records,
                                'filters' => $appliedFilters,
                                'tenant_name' => $tenantName,
                            ]);

                            return response()->streamDownload(
                                fn () => print($pdf->output()), 
                                $baseFileName . '.pdf'
                            );
                        }

                        // Excel Export
                        return \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                            ->hydrate($livewire)
                            ->useTableQuery()
                            ->withFilename($baseFileName)
                            ->withColumns([
                                \pxlrbt\FilamentExcel\Columns\Column::make('tenant.name')->heading('Tenant Name'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('month')->heading('Month'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('year')->heading('Year'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('amount')->heading('Amount (USh)'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('created_at')->heading('Date')->format('Y-m-d'),
                            ])
                            ->export();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }
}

