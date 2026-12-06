<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ImpersonationController extends Controller
{
    public function impersonateClient(Client $client, Request $request)
    {
        $current = Auth::guard('web')->user();
        if (!$current || !($current->isSuperAdmin() || $current->isAdmin() || $request->session()->has('impersonator_id'))) {
            abort(403, 'Unauthorized.');
        }

        $targetUser = null;
        if (!empty($client->email)) {
            $targetUser = User::where('email', $client->email)->first();
        }

        if (!$targetUser) {
            $email = $client->email ?: ($client->id . '@luxehomes.local');
            $targetUser = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $client->name ?: $client->id,
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'admin',
                    'is_suspended' => false,
                ]
            );
        }

        $targetUser->clients()->syncWithoutDetaching([$client->id]);

        if (!$request->session()->has('impersonator_id')) {
            $request->session()->put('impersonator_id', $current->id);
        }

        Auth::guard('web')->login($targetUser);
        $request->session()->put('password_hash_web', $targetUser->getAuthPassword());
        $request->session()->save();

        return redirect()->to(route('filament.admin.pages.dashboard', ['tenant' => $client]));
    }

    public function impersonateUser(User $user, Request $request)
    {
        $current = Auth::guard('web')->user();
        if (!$current || !($current->isSuperAdmin() || $current->isAdmin() || $request->session()->has('impersonator_id'))) {
            abort(403, 'Unauthorized.');
        }

        if (!$request->session()->has('impersonator_id')) {
            $request->session()->put('impersonator_id', $current->id);
        }

        Auth::guard('web')->login($user);
        $request->session()->put('password_hash_web', $user->getAuthPassword());
        $request->session()->save();

        $adminPanel = Filament::getPanel('admin');
        $firstTenant = $user->getTenants($adminPanel)->first();
        if (!$firstTenant) {
            $firstTenant = Client::firstOrCreate(
                ['id' => 'luxe-homes'],
                [
                    'name' => 'Luxe Homes',
                    'email' => $user->email,
                    'primary_color' => '#d4af37',
                ]
            );
            $user->clients()->syncWithoutDetaching([$firstTenant->id]);
        }

        return redirect()->to(route('filament.admin.pages.dashboard', ['tenant' => $firstTenant]));
    }

    public function stop(Request $request)
    {
        $impersonatorId = $request->session()->pull('impersonator_id');
        if ($impersonatorId) {
            $original = User::find($impersonatorId);
            if ($original) {
                Auth::guard('web')->login($original);
                $request->session()->put('password_hash_web', $original->getAuthPassword());
                $request->session()->save();
            }
        }

        return redirect('/saas');
    }
}
