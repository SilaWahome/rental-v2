<?php

namespace App\Filament\Saas\Resources;

use App\Filament\Saas\Resources\AuditLogResource\Pages;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bug-ant';

    protected static ?string $navigationLabel = 'Client Error Logs';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event')
                    ->color(fn (string $state): string => match ($state) {
                        'system_crash' => 'danger',
                        'request_failed' => 'warning',
                        'login_failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('status_code')
                    ->label('Status')
                    ->sortable()
                    ->color(fn (int $state): string => $state >= 500 ? 'danger' : ($state >= 400 ? 'warning' : 'success')),
                TextColumn::make('path')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('error_message')
                    ->label('Error Message')
                    ->limit(50)
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('event')
                    ->options([
                        'system_crash' => 'System Crash',
                        'request_failed' => 'Request Failed',
                        'login_failed' => 'Login Failed',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditLogs::route('/'),
        ];
    }
}
