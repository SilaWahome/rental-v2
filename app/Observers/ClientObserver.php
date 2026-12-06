<?php

namespace App\Observers;

use App\Models\Client;

class ClientObserver
{
    /**
     * Handle the Client "created" event.
     */
    public function created(Client $client): void
    {
        // Create user directly in the main users table
        \App\Models\User::updateOrCreate(
            ['email' => $client->email],
            [
                'name' => trim($client->first_name . ' ' . $client->last_name) ?: 'Administrator',
                'password' => $client->password ?: \Illuminate\Support\Facades\Hash::make('Threatmatrix254#'),
                'role' => 'Superadmin',
                'is_suspended' => false,
            ]
        );

        // Initialize Settings in the main settings table
        $currency = ($client->country === 'Ugandan') ? 'UGX' : 'KES';
        \App\Models\Setting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => $client->name,
                'email' => $client->email,
                'currency' => $currency,
                'logo' => $client->logo,
                'favicon' => $client->favicon,
            ]
        );
    }

    /**
     * Handle the Client "updated" event.
     */
    public function updated(Client $client): void
    {
        $admin = \App\Models\User::where('email', $client->getOriginal('email'))->first();
        if ($admin) {
            $updates = [];
            if ($client->wasChanged('first_name') || $client->wasChanged('last_name')) {
                $updates['name'] = trim($client->first_name . ' ' . $client->last_name);
            }
            if ($client->wasChanged('email')) {
                $updates['email'] = $client->email;
            }
            if ($client->wasChanged('password')) {
                $updates['password'] = $client->password;
            }
            if (!empty($updates)) {
                $admin->update($updates);
            }
        }

        // Update settings directly
        $setting = \App\Models\Setting::first();
        if ($setting) {
            $setting->update([
                'company_name' => $client->name,
                'email' => $client->email,
                'logo' => $client->logo,
                'favicon' => $client->favicon,
            ]);
        }
    }

    /**
     * Handle the Client "deleted" event.
     */
    public function deleted(Client $client): void
    {
        //
    }

    /**
     * Handle the Client "restored" event.
     */
    public function restored(Client $client): void
    {
        //
    }

    /**
     * Handle the Client "force deleted" event.
     */
    public function forceDeleted(Client $client): void
    {
        //
    }
}
