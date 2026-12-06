<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class GreetingWidget extends Widget
{
    protected string $view = 'filament.widgets.greeting-widget';

    protected int | string | array $columnSpan = 1;

    public function getGreeting(): string
    {
        $hour = now()->format('H');

        if ($hour < 12) {
            return 'Good morning';
        }

        if ($hour < 17) {
            return 'Good afternoon';
        }

        return 'Good evening';
    }

    public function getHolidayMessage(): ?string
    {
        $holidays = [
            '01-01' => 'Happy New Year! 🎆',
            '02-14' => 'Happy Valentine\'s Day! ❤️',
            '03-08' => 'Happy International Women\'s Day! 👩',
            '05-01' => 'Happy Labour Day! 👷‍♂️',
            '06-01' => 'Happy Madaraka Day! 🇰🇪',
            '10-10' => 'Happy Mazingira Day! 🌳',
            '10-20' => 'Happy Mashujaa Day! 🦸‍♂️',
            '12-12' => 'Happy Jamhuri Day! 🇰🇪',
            '12-25' => 'Merry Christmas! 🎄',
            '12-26' => 'Happy Boxing Day! 🎁',
            '03-29' => 'Happy Good Friday! 🕊️', // A sample, moves each year but just for completeness
            '04-01' => 'Happy Easter Monday! 🐇',
            '04-10' => 'Eid al-Fitr Mubarak! 🌙', // Also moves
            '06-17' => 'Eid al-Adha Mubarak! 🐑'
        ];

        $today = now()->format('m-d');

        return $holidays[$today] ?? null;
    }

    public function getUserName(): string
    {
        return Auth::user()?->name ?? 'Admin';
    }
}
