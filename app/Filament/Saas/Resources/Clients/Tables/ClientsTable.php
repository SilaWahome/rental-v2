<?php

namespace App\Filament\Saas\Resources\Clients\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Organization Name')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('email')
                    ->label('Admin Email')
                    ->searchable(),
                \Filament\Tables\Columns\ColorColumn::make('primary_color')
                    ->label('Color')
                    ->toggleable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Actions\Action::make('impersonate')
                    ->label('Login As')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalDescription('Are you sure you want to login as this organization? You will be redirected to their property dashboard.')
                    ->action(function ($record) {
                        $user = \App\Models\User::where('email', $record->email)->first();

                        if ($user) {
                            $impersonatorId = \Illuminate\Support\Facades\Auth::guard('web')->id();
                            $user->clients()->syncWithoutDetaching([$record->id]);

                            session()->put('impersonator_id', $impersonatorId);
                            \Illuminate\Support\Facades\Auth::guard('web')->login($user);
                            session()->put('password_hash_web', $user->getAuthPassword());
                            session()->save();

                            return redirect()->to(route('filament.admin.pages.dashboard', ['tenant' => $record]));
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('User not found')
                            ->body('No user account with email ' . $record->email . ' exists.')
                            ->danger()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
