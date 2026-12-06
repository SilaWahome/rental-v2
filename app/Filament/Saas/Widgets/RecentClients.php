<?php

namespace App\Filament\Saas\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RecentClients extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => \App\Models\Client::query()->latest()->limit(5))
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Organization Name')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('email')
                    ->label('Admin Email')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                \Filament\Actions\Action::make('edit')
                    ->url(fn ($record): string => \App\Filament\Saas\Resources\Clients\ClientResource::getUrl('edit', ['record' => $record]))
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary'),
            ])
            ->recordUrl(fn ($record): string => \App\Filament\Saas\Resources\Clients\ClientResource::getUrl('edit', ['record' => $record]));
    }
}
