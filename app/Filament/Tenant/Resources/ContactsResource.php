<?php

namespace App\Filament\Tenant\Resources;

use App\Models\Contact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ContactsResource extends Resource
{
    protected static ?string $model = Contact::class;

    public static function getEloquentQuery(): Builder
    {
        $tenant = auth('tenant')->user();
        $locationId = $tenant?->house?->location_id;

        return parent::getEloquentQuery()
            ->where(function (Builder $query) use ($locationId) {
                $query->where('location_id', $locationId)
                    ->orWhereNull('location_id');
            });
    }

    protected static bool $isScopedToTenant = false;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhone;

    protected static ?string $navigationLabel = 'Emergency Contacts';

    protected static ?string $modelLabel = 'Contact';

    protected static ?string $pluralModelLabel = 'Emergency Contacts';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'emergency-contacts';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Phone / Contact')
                    ->searchable()
                    ->url(fn ($record) => 'tel:' . $record->phone),
                TextColumn::make('availability')
                    ->placeholder('—')
                    ->searchable(),
            ])
            ->defaultSort('role')
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Tenant\Resources\ContactsResource\Pages\ListContacts::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
