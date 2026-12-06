<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Announcement;
use Filament\Widgets\Widget;

class AnnouncementWidget extends Widget
{
    protected string $view = 'filament.tenant.widgets.announcement-widget';

    protected int | string | array $columnSpan = 'full';

    public function getAnnouncement()
    {
        return Announcement::where('is_active', true)
            ->latest()
            ->first();
    }
}
