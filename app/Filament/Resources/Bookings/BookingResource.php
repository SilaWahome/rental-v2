<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Models\Booking;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Airbnb & Hotel Bookings';
    protected static ?string $pluralModelLabel = 'Airbnb & Hotel Bookings';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('house_id')->relationship('house', 'house_number')->required(),
            Select::make('booking_type')->options(['airbnb' => 'Airbnb', 'hotel' => 'Hotel'])->required(),
            TextInput::make('guest_name')->required(),
            TextInput::make('guest_email')->email()->required(),
            TextInput::make('guest_phone')->required(),
            DatePicker::make('check_in')->required(),
            DatePicker::make('check_out')->required(),
            TextInput::make('nights')->numeric()->required(),
            TextInput::make('nightly_rate')->numeric()->required(),
            TextInput::make('total_amount')->numeric()->required(),
            Select::make('status')->options([
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'checked_in' => 'Checked In',
                'checked_out' => 'Checked Out',
                'cancelled' => 'Cancelled',
            ])->required(),
            Select::make('payment_status')->options(['unpaid' => 'Unpaid', 'paid' => 'Paid'])->required(),
            Textarea::make('notes'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('house.house_number')->label('Unit / Room')->searchable(),
                TextColumn::make('booking_type')->badge()->sortable(),
                TextColumn::make('guest_name')->searchable(),
                TextColumn::make('guest_phone')->searchable(),
                TextColumn::make('check_in')->date()->sortable(),
                TextColumn::make('check_out')->date()->sortable(),
                TextColumn::make('nights')->numeric(),
                TextColumn::make('total_amount')->money('UGX')->sortable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('payment_status')->badge(),
            ])
            ->recordActions([
                Action::make('checkIn')
                    ->label('Check In')
                    ->color('success')
                    ->visible(fn (Booking $record) => $record->status === 'confirmed')
                    ->action(fn (Booking $record) => $record->update(['status' => 'checked_in'])),
                Action::make('checkOut')
                    ->label('Check Out')
                    ->color('info')
                    ->visible(fn (Booking $record) => $record->status === 'checked_in')
                    ->action(fn (Booking $record) => $record->update(['status' => 'checked_out'])),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
        ];
    }
}
