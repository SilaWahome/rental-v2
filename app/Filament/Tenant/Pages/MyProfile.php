<?php

namespace App\Filament\Tenant\Pages;

use App\Models\Tenant;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use BackedEnum;
use Illuminate\Contracts\Support\Htmlable;

class MyProfile extends Page implements HasForms
{
    use InteractsWithForms;
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'My Profile';

    protected static ?string $title = 'My Profile';

    public ?array $data = [];

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('Save Changes')
                ->submit('save'),
        ];
    }

    public function mount(): void
    {
        $user = Auth::guard('tenant')->user();
        if ($user) {
            $this->form->fill($user->toArray());
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile Photo')
                    ->description('Upload your photo or passport (Max 5MB). You can also use your camera to take a passport-style photo. This is required to access the dashboard.')
                    ->schema([
                        FileUpload::make('photo')
                            ->image()
                            ->maxSize(5120)
                            ->directory('tenant-photos')
                            ->disk('public')
                            ->visibility('public')
                            ->imageAspectRatio('1:1')
                            ->automaticallyCropImagesToAspectRatio()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions(['1:1'])
                            ->imagePreviewHeight('500px')
                            ->panelAspectRatio('1:1')
                            ->panelLayout('integrated')
                            ->extraAttributes(['capture' => 'user']) // Hint for camera on mobile
                            ->label('Photo / Passport'),
                    ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        $user = Auth::guard('tenant')->user();
        $photoUrl = $user?->photo_url;

        return $schema
            ->components([
                \Filament\Schemas\Components\Callout::make('photo_required')
                    ->heading('Profile Photo Required')
                    ->description('Please upload or take a passport-style photo to unlock all dashboard features.')
                    ->icon('heroicon-o-camera')
                    ->color('danger')
                    ->visible($photoUrl === null),

                \Filament\Schemas\Components\Grid::make(2)
                    ->schema([
                        \Filament\Schemas\Components\Section::make('Current Profile Card')
                            ->schema([
                                \Filament\Schemas\Components\Image::make($photoUrl ?? asset('images/default-avatar.png'), 'Your Profile Photo')
                                    ->extraAttributes([
                                        'style' => 'width: 500px; height: 500px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);'
                                    ])
                                    ->visible($photoUrl !== null),
                                \Filament\Schemas\Components\Text::make('no_photo_label')
                                    ->content('No photo uploaded yet.')
                                    ->visible($photoUrl === null),
                            ])
                            ->columnSpan(1),

                        Form::make([
                            EmbeddedSchema::make('form'),
                        ])
                        ->livewireSubmitHandler('save')
                        ->footer([
                            Actions::make([
                                Action::make('save')
                                    ->label('Update Profile')
                                    ->submit('save'),
                            ]),
                        ])
                        ->columnSpan(1),

                        \Filament\Schemas\Components\Section::make('Next of Kin Details (Read-only)')
                            ->schema([
                                \Filament\Schemas\Components\Grid::make(2)
                                    ->schema([
                                        \Filament\Schemas\Components\Group::make([
                                            \Filament\Schemas\Components\Text::make('Next of Kin Names')
                                                ->content($user?->next_of_kin_name ?? 'Not provided'),
                                            \Filament\Schemas\Components\Text::make('ID Number')
                                                ->content($user?->next_of_kin_id ?? 'Not provided'),
                                        ]),
                                        \Filament\Schemas\Components\Group::make([
                                            \Filament\Schemas\Components\Text::make('Phone Number')
                                                ->content($user?->next_of_kin_phone ?? 'Not provided'),
                                            \Filament\Schemas\Components\Text::make('Residence')
                                                ->content($user?->next_of_kin_residence ?? 'Not provided'),
                                        ]),
                                    ]),
                            ])
                            ->columnSpan(2),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = Auth::guard('tenant')->user();

        if ($user) {
            $user->update([
                'photo' => $data['photo'] ?? null,
            ]);

            Notification::make()
                ->success()
                ->title('Profile updated successfully!')
                ->send();
        }
    }
}