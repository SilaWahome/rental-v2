<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfSuspended
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If the user is suspended, restrict them
        if ($user && $user->isSuspended()) {
            // The route name for filament dashboard is 'filament.admin.pages.dashboard'
            // We want to allow the dashboard and logout routes
            $allowedRoutes = [
                'filament.admin.pages.dashboard',
                'filament.admin.auth.logout',
            ];

            if ($request->route() && !in_array($request->route()->getName(), $allowedRoutes)) {
                \Filament\Notifications\Notification::make()
                    ->title('Account Suspended')
                    ->body('Your account has been suspended. You can only view the dashboard.')
                    ->danger()
                    ->send();

                return redirect()->route('filament.admin.pages.dashboard');
            }
        }

        return $next($request);
    }
}
