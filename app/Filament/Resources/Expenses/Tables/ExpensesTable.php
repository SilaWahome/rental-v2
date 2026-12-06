<?php

namespace App\Filament\Resources\Expenses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')
                    ->label('Category')
                    ->searchable(),
                TextColumn::make('description')
                    ->searchable(),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => 'USh ' . number_format((float)$state, 2))
                    ->sortable(),
                TextColumn::make('entry_date')
                    ->label('Expense Date')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Method')
                    ->searchable(),
                TextColumn::make('transaction_reference')
                    ->label('Transaction Ref')
                    ->searchable(),
                TextColumn::make('status')
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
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
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->headerActions([
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->exports([
                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make('table')
                            ->withFilename('expenses_export_' . date('Y-m-d'))
                            ->withColumns([
                                \pxlrbt\FilamentExcel\Columns\Column::make('category')->heading('Category'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('description')->heading('Description'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('amount')->heading('Amount (USh)'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('entry_date')->heading('Expense Date')->format('Y-m-d'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('payment_method')->heading('Payment Method'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('transaction_reference')->heading('Transaction Ref'),
                            ])
                    ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->exports([
                            \pxlrbt\FilamentExcel\Exports\ExcelExport::make('table')
                                ->withFilename('selected_expenses_export_' . date('Y-m-d'))
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('category')->heading('Category'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('description')->heading('Description'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('amount')->heading('Amount (USh)'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('entry_date')->heading('Expense Date')->format('Y-m-d'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('payment_method')->heading('Payment Method'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('transaction_reference')->heading('Transaction Ref'),
                                ])
                        ])
                ]),
            ]);
    }
}
