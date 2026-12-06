<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Override Filament's default Authenticate middleware to redirect
 * unauthenticated users to our plain-HTML login (bypasses Livewire subdirectory issue).
 */
class FilamentRedirectToLogin extends \Filament\Http\Middleware\Authenticate
{
    protected function redirectTo($request): ?string
    {
        // Detect which panel is being accessed by the URL path
        if (str_contains($request->path(), 'saas')) {
            return route('auth.saas.login');
        }

        if (str_contains($request->path(), 'tenant')) {
            return route('auth.tenant.login');
        }

        // Default: admin panel login
        return route('auth.admin.login');
    }
}
