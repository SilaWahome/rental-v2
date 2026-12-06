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
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Filament\View\PanelsRenderHook;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn () => view('filament.pwa-tags'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.custom-css') . view('filament.scripts'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => session()->has('impersonator_id')
                    ? '<div style="background:#d4af37;color:#070b19;padding:8px 16px;text-align:center;font-weight:700;font-size:13px;z-index:9999;">Impersonating Client/User &mdash; <a href="' . route('saas.stop-impersonating') . '" style="text-decoration:underline;margin-left:8px;">Return to SaaS Panel</a></div>'
                    : '',
            )
            ->id('admin')
            ->path('admin')
            ->tenant(\App\Models\Client::class, slugAttribute: 'id', ownershipRelationship: 'client')
            ->viteTheme('resources/css/filament/admin/admin-theme.css')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->authGuard('web')
            ->loginRouteSlug('filament-login')
            ->sidebarCollapsibleOnDesktop()
            ->font('Outfit')
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Slate,
            ])
            ->brandName(fn () => \App\Models\Setting::first()?->company_name ?? config('app.name'))
            ->brandName(fn () => \App\Models\Setting::first()?->company_name ?? config('app.name'))
            ->brandLogo(fn () => \App\Models\Setting::first()?->logo ? asset('storage/' . \App\Models\Setting::first()->logo) : null)
            ->favicon(fn () => \App\Models\Setting::first()?->favicon ? asset('storage/' . \App\Models\Setting::first()->favicon) : null)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->resources([
                \App\Filament\Resources\Users\UserResource::class,
            ])
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament/Widgets')
            ->widgets([
                \App\Filament\Widgets\GreetingWidget::class,
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\RentCollectionChart::class,
                \App\Filament\Widgets\TopLocationsEarningsWidget::class,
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
