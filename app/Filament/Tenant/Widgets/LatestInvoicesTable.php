<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Invoice;
use App\Models\IotechTransaction;
use App\Models\WaterGarbage;
use App\Services\IotechService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Str;

class LatestInvoicesTable extends TableWidget
{
    protected static ?string $heading = 'Your Invoices';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Invoice::where('tenant_id', auth('tenant')->id())
            )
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
                        $utilities = WaterGarbage::where('tenant_id', $record->tenant_id)
                            ->where('month', $record->month)
                            ->where('year', $record->year)
                            ->first();
                        return $utilities?->total_amount ?? 0;
                    })
                    ->money(fn () => match(strtoupper(\App\Models\Setting::first()?->currency ?? 'UGX')) {
                        'KES' => 'KES',
                        'USD' => 'USD',
                        default => 'UGX',
                    }),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->getStateUsing(function (Invoice $record) {
                        $utilities = WaterGarbage::where('tenant_id', $record->tenant_id)
                            ->where('month', $record->month)
                            ->where('year', $record->year)
                            ->first();
                        return $record->amount + ($utilities?->total_amount ?? 0);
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
                    }),
                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(50),
            ])
            ->recordActions([
                Action::make('pay_iotech')
                    ->label('Pay (ioTec MoMo)')
                    ->icon('heroicon-o-device-phone-mobile')
                    ->color('success')
                    ->visible(fn (Invoice $record) => $record->status !== 'paid')
                    ->form(fn (Invoice $record) => [
                        TextInput::make('phone')
                            ->label('Mobile Money Number')
                            ->default(auth('tenant')->user()?->phone)
                            ->required(),
                        TextInput::make('amount')
                            ->label('Amount (UGX)')
                            ->numeric()
                            ->default((float) $record->amount)
                            ->required()
                            ->minValue(500),
                    ])
                    ->action(function (Invoice $record, array $data, IotechService $iotech) {
                        $tenant = auth('tenant')->user();
                        $amount = (float) $data['amount'];
                        $feeRate = (float) config('services.iotech.platform_fee_rate', 0.10);
                        $fee = round($amount * $feeRate, 2);
                        $ref = 'IOT-' . $record->id . '-' . Str::upper(Str::random(8));

                        $tx = IotechTransaction::create([
                            'reference' => $ref,
                            'client_id' => $record->client_id ?? $tenant?->client_id,
                            'tenant_id' => $tenant?->id,
                            'invoice_id' => $record->id,
                            'payer_phone' => $data['phone'],
                            'payer_name' => $tenant?->name,
                            'category' => 'MobileMoney',
                            'gross_amount' => $amount,
                            'platform_fee' => $fee,
                            'net_amount' => round($amount - $fee, 2),
                            'currency' => 'UGX',
                            'status' => 'pending',
                            'initiated_by' => 'tenant',
                        ]);

                        $res = $iotech->initializeCollection([
                            'amount' => $amount,
                            'currency' => 'UGX',
                            'reference' => $ref,
                            'phone' => $data['phone'],
                            'name' => $tenant?->name ?? 'Tenant',
                            'note' => "Rent Invoice #{$record->id}",
                        ]);

                        if ($res['success']) {
                            $tx->update(['iotech_transaction_id' => $res['transaction_id'] ?? null]);
                            Notification::make()->title('Payment Prompt Sent')->body("Approve the Mobile Money prompt on {$data['phone']} (Ref: {$ref}).")->success()->send();
                        } else {
                            $tx->update(['status' => 'failed']);
                            Notification::make()->title('Payment Failed')->body($res['message'] ?? 'Could not initiate payment.')->danger()->send();
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
