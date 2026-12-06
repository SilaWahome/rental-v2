<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentYear = now()->year;

        $months = [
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
        ];

        // Build years: current year and optionally next year
        $years = range($currentYear, $currentYear + 1);
        $yearOptions = array_combine($years, $years);

        return $schema
            ->components([
                Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Tenant Name')
                    ->native(false),

                Select::make('month')
                    ->options($months)
                    ->required()
                    ->native(false)
                    ->default(now()->format('m')),

                Select::make('year')
                    ->options($yearOptions)
                    ->required()
                    ->native(false)
                    ->default((string) $currentYear),

                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('USh'),

                \Filament\Forms\Components\Textarea::make('notes')
                    ->label('Notes / Comments')
                    ->placeholder('e.g. Paid 2 months in advance')
                    ->columnSpanFull(),

                Hidden::make('status')
                    ->default('unpaid'),
            ]);
    }
}
