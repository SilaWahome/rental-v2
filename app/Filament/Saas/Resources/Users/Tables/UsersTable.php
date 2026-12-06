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
                \Filament\Tables\Columns\TextColumn::make('active_until')
                    ->label('Valid Until')
                    ->date('M d, Y')
                    ->placeholder('Unlimited')
                    ->color(fn ($record) => $record->isExpired() ? 'danger' : 'success')
                    ->sortable(),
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
                \Filament\Actions\Action::make('reactivate')
                    ->label('Reactivate')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->isSuspended())
                    ->form([
                        \Filament\Forms\Components\Select::make('validity')
                            ->label('Active Validity Period')
                            ->options([
                                '1_month' => '1 Month',
                                '2_months' => '2 Months',
                                '3_months' => '3 Months',
                                '6_months' => '6 Months',
                                '1_year' => '1 Year',
                                'unlimited' => 'Unlimited',
                            ])
                            ->default('3_months')
                            ->required()
                            ->native(false),
                    ])
                    ->action(function ($record, array $data) {
                        $activeUntil = match ($data['validity']) {
                            '1_month' => now()->addMonth(),
                            '2_months' => now()->addMonths(2),
                            '3_months' => now()->addMonths(3),
                            '6_months' => now()->addMonths(6),
                            '1_year' => now()->addYear(),
                            default => null,
                        };

                        $record->forceFill([
                            'is_suspended' => false,
                            'active_until' => $activeUntil,
                        ])->save();

                        \Filament\Notifications\Notification::make()
                            ->title('Account Reactivated')
                            ->body($activeUntil ? 'Valid until ' . $activeUntil->format('M d, Y') : 'Unlimited validity')
                            ->success()
                            ->send();
                    }),
                \Filament\Actions\Action::make('validity')
                    ->label('Validity')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->visible(fn ($record) => ! $record->isSuspended())
                    ->form([
                        \Filament\Forms\Components\Select::make('validity')
                            ->label('Set Active Validity Period')
                            ->options([
                                '1_month' => '1 Month',
                                '2_months' => '2 Months',
                                '3_months' => '3 Months',
                                '6_months' => '6 Months',
                                '1_year' => '1 Year',
                                'unlimited' => 'Unlimited',
                            ])
                            ->default('3_months')
                            ->required()
                            ->native(false),
                    ])
                    ->action(function ($record, array $data) {
                        $activeUntil = match ($data['validity']) {
                            '1_month' => now()->addMonth(),
                            '2_months' => now()->addMonths(2),
                            '3_months' => now()->addMonths(3),
                            '6_months' => now()->addMonths(6),
                            '1_year' => now()->addYear(),
                            default => null,
                        };

                        $record->forceFill([
                            'active_until' => $activeUntil,
                        ])->save();

                        \Filament\Notifications\Notification::make()
                            ->title('Validity Updated')
                            ->body($activeUntil ? 'Valid until ' . $activeUntil->format('M d, Y') : 'Unlimited validity')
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
