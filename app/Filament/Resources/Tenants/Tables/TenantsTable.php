<?php

namespace App\Filament\Resources\Tenants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Setting;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uuid')
                    ->label('UUID')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                \Filament\Tables\Columns\ImageColumn::make('photo')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('id_number')
                    ->searchable(),
                TextColumn::make('house_id')
                    ->numeric()
                    ->sortable(),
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
                \Filament\Actions\ViewAction::make(),
                EditAction::make(),
                \Filament\Actions\Action::make('send_sms')
                    ->label('Send SMS')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->form([
                        \Filament\Forms\Components\Select::make('template_id')
                            ->label('SMS Template')
                            ->options(\App\Models\SmsTemplate::pluck('title', 'id'))
                            ->required(),
                    ])
                    ->action(function (\App\Models\Tenant $record, array $data) {
                        $template = \App\Models\SmsTemplate::find($data['template_id']);
                        $service = new \App\Services\SmsService();
                        
                        if ($service->sendSms($record, $template->content)) {
                            \Filament\Notifications\Notification::make()
                                ->title('SMS Sent Successfully')
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Failed to Send SMS - No Phone')
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('download_lease')
                    ->label('Lease Agreement')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('warning')
                    ->action(function (\App\Models\Tenant $record) {
                        $settings = Setting::first();
                        $pdf = Pdf::loadView('pdf.lease-agreement', [
                            'tenant' => $record,
                            'settings' => $settings,
                        ]);
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->stream();
                        }, "Lease_Agreement_{$record->first_name}_{$record->last_name}.pdf");
                    }),
                Action::make('download_id_card')
                    ->label('ID Card (PDF)')
                    ->icon('heroicon-o-identification')
                    ->color('info')
                    ->action(function (\App\Models\Tenant $record) {
                        $settings = Setting::first();
                        $pdf = Pdf::loadView('pdf.tenant-card', [
                            'tenant' => $record,
                            'settings' => $settings,
                        ]);
                        // Set paper size to A5 for the card
                        $pdf->setPaper('a5', 'portrait');
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->stream();
                        }, "LUXEHOMES_ID_{$record->first_name}_{$record->last_name}.pdf");
                    }),
                \Filament\Actions\Action::make('copy_login_link')
                    ->label('Copy Login Link')
                    ->icon('heroicon-o-clipboard-document')
                    ->color('gray')
                    ->action(function (\App\Models\Tenant $record) {
                        $url = route('tenant.link', ['tenant' => $record->uuid]);
                        
                        $this->dispatch('copy-to-clipboard', text: $url);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Link Copied to Clipboard')
                            ->success()
                            ->send();
                    })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \Filament\Actions\BulkAction::make('send_bulk_sms')
                        ->label('Send SMS to Selected')
                        ->icon('heroicon-o-chat-bubble-left-ellipsis')
                        ->form([
                            \Filament\Forms\Components\Select::make('template_id')
                                ->label('SMS Template')
                                ->options(\App\Models\SmsTemplate::pluck('title', 'id'))
                                ->required(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {
                            $template = \App\Models\SmsTemplate::find($data['template_id']);
                            $service = new \App\Services\SmsService();
                            
                            $successCount = 0;
                            foreach ($records as $record) {
                                if ($service->sendSms($record, $template->content)) {
                                    $successCount++;
                                }
                            }
                            
                            \Filament\Notifications\Notification::make()
                                ->title("SMS Sent to $successCount Tenants")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}
