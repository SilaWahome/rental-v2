<?php

namespace App\Filament\Saas\Resources\Users\Pages;

use App\Filament\Saas\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        $user = $this->record;

        if ($user->role === 'Superadmin' || $user->role === 'Admin') {
            // Create a "blank project" (Tenant) for the new user
            $tenant = \App\Models\Tenant::create([
                'name' => $user->name . "'s Project",
                'email' => $user->email,
                'password' => $user->password, // Using same password hash for convenience in this simple setup
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
            ]);

            // Link the user to the new tenant
            $user->tenants()->attach($tenant->id);
        }
    }
}
