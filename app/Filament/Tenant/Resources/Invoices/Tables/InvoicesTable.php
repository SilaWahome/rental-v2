<?php

namespace App\Filament\Tenant\Resources\Invoices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Invoice;
use App\Models\WaterGarbage;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('month')
                    ->searchable(),
                TextColumn::make('year')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Rent Amount')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->sortable(),
                TextColumn::make('utilities_amount')
                    ->label('Utilities')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->getUtilities()?->total_amount ?? 0;
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->getStateUsing(function (Invoice $record) {
                        return $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->weight('bold'),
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
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Actions\Action::make('pay')
                    ->label('Pay via PesaPal')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->visible(fn (\App\Models\Invoice $record) => in_array($record->status, ['unpaid', 'partial']))
                    ->modalHeading(fn (\App\Models\Invoice $record) => "Secure Payment for {$record->month} {$record->year}")
                    ->modalDescription(fn (\App\Models\Invoice $record) => "Select your preferred checkout currency and adjust the payment amount if needed. Note: Payments will automatically apply to oldest outstanding arrears first.")
                    ->form([
                        \Filament\Forms\Components\Select::make('currency')
                            ->label('Select Payment Currency')
                            ->options([
                                'KES' => 'Kenyan Shilling (KES)',
                                'UGX' => 'Ugandan Shilling (UGX)',
                                'USD' => 'US Dollar (USD)',
                            ])
                            ->default(function () {
                                $settingCurrency = strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX');
                                if ($settingCurrency === 'USh') return 'UGX';
                                return in_array($settingCurrency, ['KES', 'UGX', 'USD']) ? $settingCurrency : 'UGX';
                            })
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('amount')
                            ->label('Amount to Pay')
                            ->numeric()
                            ->default(function (\App\Models\Invoice $record) {
                                $totalAmt = $record->amount + ($record->getUtilities()?->total_amount ?? 0);
                                $totalPaid = $record->payments()->sum('amount');
                                return max(0, $totalAmt - $totalPaid);
                            })
                            ->required(),
                    ])
                    ->action(function (\App\Models\Invoice $record, array $data) {
                        $route = (strtoupper($data['currency']) === 'KES') ? 'paystack.pay' : 'pesapal.pay';
                        return redirect()->route($route, [
                            'invoice' => $record->id,
                            'currency' => $data['currency'],
                            'amount' => $data['amount'],
                        ]);
                    }),
                \Filament\Actions\Action::make('downloadReceipt')
                    ->label('Download Receipt')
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
                    })
            ])
            ->toolbarActions([
                //
            ]);
    }
}
