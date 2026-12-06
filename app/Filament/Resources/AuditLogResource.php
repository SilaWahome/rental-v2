<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\FiltersLayout;
use UnitEnum;

class AuditLogResource extends Resource
{
    protected static bool $isScopedToTenant = false;
    protected static ?string $model = AuditLog::class;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|UnitEnum|null $navigationGroup = 'Systems';

    protected static ?string $navigationLabel = 'Audit Logs';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Details')
                    ->schema([
                        DateTimePicker::make('created_at')
                            ->label('Timestamp')
                            ->disabled(),
                        TextInput::make('user.name')
                            ->label('User')
                            ->disabled(),
                        TextInput::make('event')
                            ->disabled(),
                        TextInput::make('status_code')
                            ->label('Status Code')
                            ->disabled(),
                    ])->columns(2),
                
                Section::make('Request Info')
                    ->schema([
                        TextInput::make('path')
                            ->disabled(),
                        TextInput::make('method')
                            ->disabled(),
                        TextInput::make('ip_address')
                            ->label('IP Address')
                            ->disabled(),
                        Textarea::make('user_agent')
                            ->disabled()
                            ->columnSpanFull(),
                    ])->columns(3),

                Section::make('Data & Errors')
                    ->schema([
                        KeyValue::make('payload')
                            ->disabled()
                            ->columnSpanFull(),
                        Textarea::make('error_message')
                            ->label('Error Message')
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event')
                    ->color(fn (string $state): string => match ($state) {
                        'login' => 'success',
                        'login_failed' => 'danger',
                        'logout' => 'gray',
                        'request_failed' => 'warning',
                        'request_success' => 'info',
                        'broken_link' => 'warning',
                        'system_crash' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('path')
                    ->searchable(),
                TextColumn::make('method')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status_code')
                    ->label('Status')
                    ->sortable()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 500 => 'danger',
                        $state >= 400 => 'warning',
                        $state >= 200 => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(),
                TextColumn::make('error_message')
                    ->label('Error')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('event')
                    ->options([
                        'login' => 'Login',
                        'login_failed' => 'Login Failed',
                        'logout' => 'Logout',
                        'request_success' => 'Request Success',
                        'request_failed' => 'Request Failed',
                        'broken_link' => 'Broken Link (404)',
                        'system_crash' => 'System Crash (500)',
                    ]),
                SelectFilter::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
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
