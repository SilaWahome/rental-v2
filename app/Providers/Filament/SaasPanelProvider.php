<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SaasPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('saas')
            ->path('saas')
            ->viteTheme('resources/css/filament/saas/saas-theme.css')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->authGuard('web')
            ->font('Outfit')
            ->colors([
                'primary' => '#d4af37',
                'gray' => Color::Slate,
            ])
            ->brandName(fn () => \App\Models\Setting::first()?->company_name ? \App\Models\Setting::first()?->company_name . ' SaaS' : 'SaaS Panel')
            ->brandLogo(fn () => \App\Models\Setting::first()?->logo ? asset('storage/' . \App\Models\Setting::first()->logo) : null)
            ->favicon(fn () => \App\Models\Setting::first()?->favicon ? asset('storage/' . \App\Models\Setting::first()->favicon) : null)
            ->discoverResources(in: app_path('Filament/Saas/Resources'), for: 'App\Filament\Saas\Resources')
            ->discoverPages(in: app_path('Filament/Saas/Pages'), for: 'App\Filament\Saas\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Saas/Widgets'), for: 'App\Filament\Saas\Widgets')
            ->widgets([
                \App\Filament\Saas\Widgets\SaasStatsWidget::class,
                \App\Filament\Saas\Widgets\CodeAnalysisWidget::class,
                \App\Filament\Widgets\GreetingWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                \App\Http\Middleware\FilamentRedirectToLogin::class,
                \App\Http\Middleware\CheckIfSuspended::class,
            ]);
    }
}
