<?php
$chunks = [
"<?php\n\nnamespace App\Filament\Pages;\n\nuse Filament\Pages\Page;\nuse Filament\Forms\Contracts\HasForms;\nuse Filament\Forms\Concerns\InteractsWithForms;\n",
"use Filament\Forms\Form;\nuse Filament\Forms\Components\TextInput;\nuse Filament\Forms\Components\Textarea;\nuse Filament\Forms\Components\FileUpload;\n",
"use Filament\Forms\Components\Section;\nuse Filament\Notifications\Notification;\nuse App\Models\Setting;\n\nclass GeneralSettings extends Page implements HasForms\n{\n",
"    use InteractsWithForms;\n\n    protected static \$navigationIcon = 'heroicon-o-cog-6-tooth';\n    protected static \$navigationGroup = 'System';\n",
"    protected ?string \$heading = 'Company Settings';\n    protected string \$view = 'filament.pages.general-settings';\n\n    public ?array \$data = [];\n\n",
"    public function mount(): void\n    {    \$setting = Setting::first();\n        if (\$setting) { \$this->form->fill(\$setting->toArray()); } else { \$this->form->fill(); }\n    }\n\n",
"    public function form(Form \$form): Form\n    {\n        return \$form->schema([\n                Section::make('Digital Letterhead Settings')\n",
"                    ->description('Upload your logo and details for Lease Agreements.')\n                    ->schema([\n                        FileUpload::make('logo')->label('Logo')->image()->directory('settings'),\n",
"                        TextInput::make('company_name')->label('Name')->maxLength(255),\n                        TextInput::make('phone')->label('Phone')->tel(),\n",
"                        TextInput::make('email')->label('Email')->email(),\n                        Textarea::make('address')->label('Address')->columnSpanFull(),\n                    ])->columns(2),\n            ])->statePath('data');\n    }\n\n",
"    public function save(): void\n    {\n        \$data = \$this->form->getState();\n        \$setting = Setting::first();\n        if (\$setting) { \$setting->update(\$data); } else { Setting::create(\$data); }\n",
"        Notification::make()->title('Settings Saved!')->success()->send();\n    }\n}\n"
];

$fh = fopen('app/Filament/Pages/GeneralSettings.php', 'w');
foreach($chunks as $chunk) {
    fwrite($fh, $chunk);
}
fclose($fh);
echo "Written chunked file.\n";
