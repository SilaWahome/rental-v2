<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('invoice_id')
                    ->label('Invoice')
                    ->options(function () {
                        return \App\Models\Invoice::with('tenant')
                            ->get()
                            ->mapWithKeys(fn ($invoice) => [
                                $invoice->id => ($invoice->tenant?->name ?? 'Unknown') . ' #' . $invoice->id,
                            ]);
                    })
                    ->searchable()
                    ->required()
                    ->native(false),

                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('USh'),

                Select::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'Cash'         => 'Cash',
                        'Bank'         => 'Bank',
                        'Mobile Money' => 'Mobile Money',
                    ])
                    ->required()
                    ->native(false)
                    ->live(),

                TextInput::make('reference')
                    ->label('Transaction Reference')
                    ->placeholder('Enter receipt/transaction code')
                    ->required(),

                DatePicker::make('payment_date')
                    ->label('Payment Date')
                    ->required()
                    ->default(now())
                    ->native(false),
            ]);
    }
}
