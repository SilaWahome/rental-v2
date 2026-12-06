<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the admin login form (standard HTML, no Livewire)
     */
    public function showAdminLogin(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return $this->redirectToAdmin(Auth::guard('web')->user());
        }
        return view('auth.admin-login', ['panel' => 'admin']);
    }

    /**
     * Show the saas login form
     */
    public function showSaasLogin(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return redirect(route('filament.saas.pages.dashboard'));
        }
        return view('auth.admin-login', ['panel' => 'saas']);
    }

    /**
     * Handle admin/saas login POST
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
            'panel'    => 'required|in:admin,saas',
        ], [
            'email.required'    => 'Email address is required.',
            'password.required' => 'Password is required.',
        ]);

        // Rate limiting
        $key = 'login.' . Str::lower($request->email) . '.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->withInput($request->only('email', 'panel'));
        }

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::guard('web')->attempt($credentials, $remember)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $user  = Auth::guard('web')->user();
            $panel = $request->input('panel', 'admin');

            // Check panel access
            if ($panel === 'saas') {
                if (!($user->isSuperAdmin() || $user->isAdmin())) {
                    Auth::guard('web')->logout();
                    return back()->withErrors(['email' => 'You do not have access to this panel.'])->withInput($request->only('email', 'panel'));
                }
                return redirect(route('filament.saas.pages.dashboard'));
            }

            return $this->redirectToAdmin($user);
        }

        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email', 'panel'));
    }

    /**
     * Show the tenant login form
     */
    public function showTenantLogin(Request $request)
    {
        if (Auth::guard('tenant')->check()) {
            return redirect(route('filament.tenant.pages.dashboard'));
        }
        return view('auth.tenant-login');
    }

    /**
     * Handle tenant login POST
     */
    public function tenantLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $key = 'tenant-login.' . Str::lower($request->email) . '.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "Too many attempts. Try again in {$seconds} seconds."]);
        }

        if (Auth::guard('tenant')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            return redirect(route('filament.tenant.pages.dashboard'));
        }

        RateLimiter::hit($key, 60);
        return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->withInput(['email' => $request->email]);
    }

    protected function redirectToAdmin($user)
    {
        $adminPanel = \Filament\Facades\Filament::getPanel('admin');
        $firstTenant = $user?->getTenants($adminPanel)->first();
        if (!$firstTenant && $user) {
            $firstTenant = \App\Models\Client::firstOrCreate(
                ['id' => 'luxe-homes'],
                [
                    'name' => 'Luxe Homes',
                    'email' => $user->email,
                    'primary_color' => '#d4af37',
                ]
            );
            $user->clients()->syncWithoutDetaching([$firstTenant->id]);
        }
        if ($firstTenant) {
            return redirect(route('filament.admin.pages.dashboard', ['tenant' => $firstTenant]));
        }
        return redirect('/admin');
    }

    /**
     * One-click functional demo login for the Tenant Portal
     */
    public function demoLogin(Request $request)
    {
        $demoTenant = \App\Models\Tenant::firstOrCreate(
            ['email' => 'demo@luxehomes.com'],
            [
                'first_name' => 'Demo',
                'last_name' => 'Tenant',
                'phone' => '+256700000000',
                'password' => 'password123',
                'lease_provider' => 'LuxeHomes Demo',
                'photo' => 'assets/luxury_1.png',
            ]
        );

        Auth::guard('tenant')->login($demoTenant, false);
        $request->session()->regenerate();

        return redirect()->route('filament.tenant.pages.dashboard');
    }

    /**
     * Log out the user
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('tenant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
