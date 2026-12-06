<?php
$hex = bin2hex(<<<'PHP'
<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;
use App\Models\Setting;

class GeneralSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static $navigationGroup = 'System';
    protected ?string $heading = 'Company Settings';
    protected string $view = 'filament.pages.general-settings';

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

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Digital Letterhead Settings')
                    ->description('Upload your logo and enter details to be used on all generated Lease Agreements and Invoices.')
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Company / Agency Logo')
                            ->image()
                            ->directory('settings'),
                        TextInput::make('company_name')
                            ->label('Company or Owner Name')
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Contact Phone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Contact Email')
                            ->email()
                            ->maxLength(255),
                        Textarea::make('address')
                            ->label('Physical Address')
                            ->columnSpanFull(),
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

        Notification::make()
            ->title('Settings Saved!')
            ->success()
            ->send();
    }
}
PHP
);

file_put_contents('app/Filament/Pages/GeneralSettings.php', hex2bin($hex));
echo "Hex Written: " . strlen($hex)/2 . " bytes\n";
