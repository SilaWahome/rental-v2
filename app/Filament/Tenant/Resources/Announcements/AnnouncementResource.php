<?php

namespace App\Filament\Tenant\Resources\Announcements;

use App\Filament\Tenant\Resources\Announcements\Pages\ListAnnouncements;
use App\Filament\Tenant\Resources\Announcements\Pages\ViewAnnouncement;
use App\Models\Announcement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static bool $isScopedToTenant = false;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Announcement')
                    ->schema([
                        TextInput::make('title')
                            ->disabled(),
                        FileUpload::make('image')
                            ->image()
                            ->hidden(fn ($record) => ! $record?->image)
                            ->disabled()
                            ->dehydrated(false),
                        RichEditor::make('content')
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->circular(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'view' => ViewAnnouncement::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
