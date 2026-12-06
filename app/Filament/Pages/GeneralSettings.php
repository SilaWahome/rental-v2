<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\Setting;
use BackedEnum;
use UnitEnum;

class GeneralSettings extends Page implements HasForms
{
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string | \UnitEnum | null $navigationGroup = 'Systems';
    protected ?string $heading = 'Company Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = Setting::first();
        if ($setting) {
            $this->form->fill($setting->toArray());
        } else {
            $this->form->fill();
        }
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save Settings')
                            ->submit('save'),
                    ]),
                ]),
            ]);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Digital Letterhead Settings')
                    ->description('Upload your logo and details for Lease Agreements.')
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->directory('settings')
                            ->minSize(3)
                            ->maxSize(5120),
                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->directory('settings')
                            ->minSize(3)
                            ->maxSize(5120),
                        TextInput::make('company_name')->label('Name')->maxLength(255),
                        TextInput::make('phone')->label('Phone')->tel(),
                        TextInput::make('email')->label('Email')->email(),
                        \Filament\Forms\Components\Radio::make('tax_type')
                            ->label('Tax Resident Status')
                            ->options(function ($get) {
                                $currency = $get('currency') ?? 'UGX';
                                if (strtoupper($currency) === 'KES') {
                                    return [
                                        'individual' => 'Individual / Residential Rental Income Tax (7.5% on Gross rent)',
                                        'company' => 'Company (30% tax on profit, 50% expense cap)',
                                    ];
                                }
                                return [
                                    'individual' => 'Individual (12% tax after 2.8M threshold)',
                                    'company' => 'Company (30% tax on profit, 50% expense cap)',
                                ];
                            })
                            ->default('individual')
                            ->required()
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Select::make('currency')
                            ->label('System Default Currency')
                            ->options([
                                'UGX' => 'Ugandan Shilling (UGX)',
                                'KES' => 'Kenyan Shilling (KES)',
                                'USD' => 'US Dollar (USD)',
                            ])
                            ->default('UGX')
                            ->required()
                            ->live(),
                        Textarea::make('address')->label('Address')->columnSpanFull(),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $setting = Setting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            Setting::create($data);
        }

        Notification::make()->title('Settings Saved!')->success()->send();
    }
}
