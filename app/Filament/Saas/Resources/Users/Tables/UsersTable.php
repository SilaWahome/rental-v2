<?php

namespace App\Filament\Saas\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                \Filament\Tables\Columns\IconColumn::make('is_suspended')
                    ->boolean()
                    ->label('Suspended'),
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
                    ->modalDescription('Are you sure you want to login as this user? You will be redirected to their property dashboard.')
                    ->action(function ($record) {
                        $impersonatorId = \Illuminate\Support\Facades\Auth::guard('web')->id();
                        session()->put('impersonator_id', $impersonatorId);

                        \Illuminate\Support\Facades\Auth::guard('web')->login($record);
                        session()->put('password_hash_web', $record->getAuthPassword());
                        session()->save();

                        $adminPanel = \Filament\Facades\Filament::getPanel('admin');
                        $firstTenant = $record->getTenants($adminPanel)->first();
                        if ($firstTenant) {
                            return redirect()->to(route('filament.admin.pages.dashboard', ['tenant' => $firstTenant]));
                        }

                        return redirect('/admin');
                    }),
                \Filament\Actions\Action::make('suspend')
                    ->label('Suspend')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Suspend this user? They will lose access to all panels.')
                    ->visible(fn ($record) => ! $record->isSuspended() && $record->id !== auth()->id())
                    ->action(function ($record) {
                        $record->forceFill(['is_suspended' => true])->save();
                        \Filament\Notifications\Notification::make()
                            ->title('User suspended')
                            ->warning()
                            ->send();
                    }),
                \Filament\Actions\Action::make('unsuspend')
                    ->label('Unsuspend')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->isSuspended())
                    ->action(function ($record) {
                        $record->forceFill(['is_suspended' => false])->save();
                        \Filament\Notifications\Notification::make()
                            ->title('User unsuspended')
                            ->success()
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
