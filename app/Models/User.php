<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\HasTenants;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public function getTenants(Panel $panel): array|Collection
    {
        if ($this->isSuperAdmin() || session()->has('impersonator_id')) {
            return Client::all();
        }

        $clients = $this->clients()->get();
        if ($clients->isEmpty()) {
            return Client::query()->limit(1)->get();
        }

        return $clients;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        if ($this->isSuperAdmin() || session()->has('impersonator_id')) {
            return true;
        }

        if ($this->clients()->count() === 0) {
            return true;
        }

        return $this->clients()->whereKey($tenant->getKey())->exists();
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 'client_user', 'user_id', 'client_id');
    }

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class, 'tenant_user');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_suspended',
        'active_until',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_suspended' => 'boolean',
            'active_until' => 'datetime',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->isSuspended()) {
            return false;
        }

        // SaaS panel: accessible to superadmin/admin roles only
        if ($panel->getId() === 'saas') {
            return $this->isSuperAdmin() || $this->isAdmin();
        }

        // Admin panel: accessible to admin/superadmin/staff roles (or active impersonation)
        if ($panel->getId() === 'admin') {
            return session()->has('impersonator_id') || $this->isSuperAdmin() || $this->isAdmin() || $this->isStaff();
        }

        return false;
    }

    public function isAdmin(): bool
    {
        $role = strtolower($this->role ?? '');
        return in_array($role, ['admin', 'superadmin'], true) || str_starts_with($role, 'supera');
    }

    public function isSuspended(): bool
    {
        if ((bool) $this->is_suspended) {
            return true;
        }

        return $this->isExpired();
    }

    public function isExpired(): bool
    {
        return $this->active_until !== null && $this->active_until->isPast();
    }

    public function isSuperAdmin(): bool
    {
        $role = strtolower($this->role ?? '');
        return $role === 'superadmin' || str_starts_with($role, 'supera');
    }

    public function isStaff(): bool
    {
        return strtolower($this->role ?? '') === 'staff';
    }
}
