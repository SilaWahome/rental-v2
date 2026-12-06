<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category')
                    ->label('Category')
                    ->options([
                        'Payables'    => 'Payables',
                        'Maintenance' => 'Maintenance',
                        'Bills'       => 'Bills',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('description')
                    ->required()
                    ->maxLength(255),

                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('USh'),

                DatePicker::make('entry_date')
                    ->label('Expense Date')
                    ->required()
                    ->default(now())
                    ->native(false),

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

                TextInput::make('transaction_reference')
                    ->label('Transaction Reference')
                    ->placeholder('Enter receipt / transaction code')
                    ->required(),
            ]);
    }
}
