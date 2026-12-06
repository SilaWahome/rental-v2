<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\PaymentAllocation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TenantPaymentLedgerWidget extends TableWidget
{
    protected static ?string $heading = 'Payment History & Ledger Allocations';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 5;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PaymentAllocation::where('tenant_id', auth('tenant')->id())
            )
            ->columns([
                TextColumn::make('created_at')
                    ->label('Allocation Date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('payment.payment_method')
                    ->label('Method')
                    ->default('PesaPal'),
                TextColumn::make('payment.reference')
                    ->label('Transaction Reference')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Allocated Amount')
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    })
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Ledger Classification')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'regular' => 'success',
                        'arrears' => 'warning',
                        'overpayment' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'regular' => 'Regular Rent Payment',
                        'arrears' => 'Payment of Arrears',
                        'overpayment' => 'Overpayment Credit',
                        default => $state,
                    }),
                TextColumn::make('month_reference')
                    ->label('Month Reference')
                    ->getStateUsing(fn (PaymentAllocation $record) => trim("{$record->month} {$record->year}"))
                    ->placeholder('N/A'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
