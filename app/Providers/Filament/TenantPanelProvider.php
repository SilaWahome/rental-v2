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

use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Filament\View\PanelsRenderHook;

class TenantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.custom-css') . view('filament.scripts'),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn () => view('filament.pwa-tags'),
            )
            ->id('tenant')

            ->path('tenant')
            ->viteTheme('resources/css/filament/tenant/tenant-theme.css')
            ->font('Outfit')
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Slate,
            ])
            ->brandName(fn () => \App\Models\Setting::first()?->company_name ?? config('app.name'))
            ->brandName(fn () => \App\Models\Setting::first()?->company_name ?? config('app.name'))
            ->brandLogo(fn () => \App\Models\Setting::first()?->logo ? asset('storage/' . \App\Models\Setting::first()->logo) : null)
            ->favicon(fn () => \App\Models\Setting::first()?->favicon ? asset('storage/' . \App\Models\Setting::first()->favicon) : null)
            ->discoverResources(in: app_path('Filament/Tenant/Resources'), for: 'App\Filament\Tenant\Resources')
            ->discoverPages(in: app_path('Filament/Tenant/Pages'), for: 'App\Filament\Tenant\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Tenant/Widgets'), for: 'App\Filament\Tenant\Widgets')
            ->widgets([
                \App\Filament\Tenant\Widgets\AnnouncementWidget::class,
                \App\Filament\Tenant\Widgets\LatestInvoicesTable::class,
                \App\Filament\Tenant\Widgets\ArrearsOverviewWidget::class,
                \App\Filament\Tenant\Widgets\TenantPaymentLedgerWidget::class,
                AccountWidget::class,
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
                \App\Http\Middleware\InjectTenantBranding::class,
            ])
            ->login(\App\Filament\Tenant\Auth\Login::class)
            ->registration(\App\Filament\Tenant\Auth\Register::class)
            ->passwordReset()
            ->authGuard('tenant')
            ->authMiddleware([
                \App\Http\Middleware\FilamentRedirectToLogin::class,
                \App\Http\Middleware\EnsureTenantHasPhoto::class,
                \App\Http\Middleware\LogTenantActivity::class,
            ]);
    }
}
