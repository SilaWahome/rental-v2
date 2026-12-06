<?php

namespace App\Filament\Widgets;

use App\Models\PaymentAllocation;
use App\Models\Tenant;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Model;

class TenantLedgerWidget extends TableWidget
{
    public ?Model $record = null; // Passed from ViewTenant page

    protected static ?string $heading = 'Payment History & Ledger Allocations';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $tenant = $this->record ?: auth('tenant')->user();

        if (!$tenant || !$tenant instanceof Tenant) {
            return $table->query(PaymentAllocation::query()->whereRaw('1=0'));
        }

        return $table
            ->query(
                PaymentAllocation::where('tenant_id', $tenant->id)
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
