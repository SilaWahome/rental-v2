<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
 use App\Traits\HandlesAiChat;

class AiAssistant extends Page
{
     use HandlesAiChat;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'AI Assistant';

    protected static ?string $title = 'AI Assistant';

    protected static ?string $slug = 'ai-assistant';

    protected static string | \UnitEnum | null $navigationGroup = 'Systems';

    protected string $view = 'filament.pages.ai-assistant';
 
     public function mount()
     {
         $this->initializeChat();
     }

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }
}
