<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureTenantHasPhoto
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Only enforce for logged in tenants
        if ($user && empty($user->photo)) {
            // Bypass for Demo Tenant
            if ($user->email === 'demo@luxehomes.com') {
                return $next($request);
            }
            $routeName = $request->route() ? $request->route()->getName() : null;
            
            // Allow access to MyProfile page and Logout
            $allowedRoutes = [
                'filament.tenant.pages.my-profile',
                'filament.tenant.auth.logout',
            ];

            if (!in_array($routeName, $allowedRoutes)) {
                return redirect()->route('filament.tenant.pages.my-profile', ['tenant' => $user])
                    ->with('warning', 'Please upload your profile photo/passport to access the dashboard.');
            }
        }

        return $next($request);
    }
}
