<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Tenant;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_id')
                    ->label('Invoice')
                    ->formatStateUsing(fn ($state, $record) => ($record->invoice?->tenant?->name ?? 'Unknown') . ' #' . $state)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => 'USh ' . number_format((float)$state, 2))
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Method')
                    ->searchable(),
                TextColumn::make('reference')
                    ->label('Transaction Ref')
                    ->searchable(),
                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date('d M Y')
                    ->sortable(),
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
                SelectFilter::make('tenant_id')
                    ->label('Client / Tenant')
                    ->relationship('invoice.tenant', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('month')
                    ->options([
                        'January' => 'January', 'February' => 'February', 'March' => 'March',
                        'April' => 'April', 'May' => 'May', 'June' => 'June',
                        'July' => 'July', 'August' => 'August', 'September' => 'September',
                        'October' => 'October', 'November' => 'November', 'December' => 'December',
                    ])
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereMonth('payment_date', date('m', strtotime($v))))),
                SelectFilter::make('quarter')
                    ->options([
                        '1' => 'Q1 (Jan - Mar)',
                        '2' => 'Q2 (Apr - Jun)',
                        '3' => 'Q3 (Jul - Sep)',
                        '4' => 'Q4 (Oct - Dec)',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            $startMonth = ($data['value'] - 1) * 3 + 1;
                            $endMonth = $startMonth + 2;
                            $query->whereMonth('payment_date', '>=', $startMonth)
                                  ->whereMonth('payment_date', '<=', $endMonth);
                        }
                    }),
                SelectFilter::make('half_year')
                    ->label('Half-Yearly')
                    ->options([
                        '1' => 'H1 (Jan - Jun)',
                        '2' => 'H2 (Jul - Dec)',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            if ($data['value'] === '1') {
                                $query->whereMonth('payment_date', '<=', 6);
                            } else {
                                $query->whereMonth('payment_date', '>', 6);
                            }
                        }
                    }),
                SelectFilter::make('year')
                    ->options(fn () => \App\Models\Payment::query()->distinct()->pluck('payment_date')->map(fn($d) => date('Y', strtotime($d)))->unique()->sortDesc()->combine(\App\Models\Payment::query()->distinct()->pluck('payment_date')->map(fn($d) => date('Y', strtotime($d)))->unique()->sortDesc())->toArray())
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereYear('payment_date', $v))),
                
                \Filament\Tables\Filters\Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('created_from')->label('From'),
                        \Filament\Forms\Components\DatePicker::make('created_until')->label('Until'),
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('payment_date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('payment_date', '<=', $date),
                            );
                    })
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make(),
                Action::make('downloadReceipt')
                    ->label('Receipt')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->action(function (\App\Models\Payment $record) {
                        $invoice = $record->invoice;
                        $settings = \App\Models\Setting::first();
                        $utilities = $invoice->getUtilities();
                        
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.receipt', [
                            'invoice' => $invoice,
                            'settings' => $settings,
                            'utilities' => $utilities,
                        ]);

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'Receipt_' . $invoice->id . '.pdf'
                        );
                    })
            ])
            ->headerActions([
                Action::make('location_reports')
                    ->label('Location Financial Summary')
                    ->icon('heroicon-o-presentation-chart-line')
                    ->color('warning')
                    ->url(fn () => \App\Filament\Pages\LocationReports::getUrl()),
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->exports([
                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make('table')
                            ->withFilename('payments_export_' . date('Y-m-d'))
                            ->withColumns([
                                \pxlrbt\FilamentExcel\Columns\Column::make('invoice.tenant.name')->heading('Tenant Name'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('invoice.tenant.house.house_number')->heading('House Number'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('invoice_id')->heading('Invoice #'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('amount')->heading('Amount Paid (USh)'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('payment_method')->heading('Payment Method'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('reference')->heading('Transaction Ref'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('payment_date')->heading('Payment Date')->format('Y-m-d'),
                            ])
                    ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->exports([
                            \pxlrbt\FilamentExcel\Exports\ExcelExport::make('table')
                                ->withFilename('selected_payments_export_' . date('Y-m-d'))
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('invoice.tenant.name')->heading('Tenant Name'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('invoice.tenant.house.house_number')->heading('House Number'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('invoice_id')->heading('Invoice #'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('amount')->heading('Amount Paid (USh)'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('payment_method')->heading('Payment Method'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('reference')->heading('Transaction Ref'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('payment_date')->heading('Payment Date')->format('Y-m-d'),
                                ])
                        ])
                ]),
            ]);
    }
}
