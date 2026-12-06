<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;
use App\Listeners\LogAuthenticationAction;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        \App\Models\Tenant::observe(\App\Observers\TenantObserver::class);
        \App\Models\Client::observe(\App\Observers\ClientObserver::class);

        Event::listen(Login::class, LogAuthenticationAction::class);
        Event::listen(Failed::class, LogAuthenticationAction::class);
        Event::listen(Logout::class, LogAuthenticationAction::class);

        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            if (method_exists($user, 'isSuspended') && $user->isSuspended()) {
                // Allow only dashboard and logout related abilities if any?
                // Actually, Filament uses 'view' or 'viewAny' for resources.
                // We should only allow accessing the dashboard.
                // However, Gate is lower level.
                // Let's just return false for everything if suspended.
                // The middleware already handles the route protection.
                // This will handle the navigation visibility.
                return false;
            }
        });
    }
}
