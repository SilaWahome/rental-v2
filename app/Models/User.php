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
        return $this->tenants;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->tenants->contains($tenant);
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
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // SaaS panel: accessible to superadmin/admin roles OR specific emails
        if ($panel->getId() === 'saas') {
            if ($this->isSuperAdmin() || $this->isAdmin()) {
                return true;
            }
            return in_array($this->email, ['silaswahomeg@gmail.com', 'aquafina@daytoday.co.ke']);
        }

        // Admin panel: accessible to admin/superadmin/staff roles
        if ($panel->getId() === 'admin') {
            return $this->isSuperAdmin() || $this->isAdmin() || $this->isStaff();
        }

        // All other panels: allow any authenticated user
        // Suspension is handled separately by the CheckIfSuspended middleware
        return true;
    }

    public function isAdmin(): bool
    {
        $role = strtolower($this->role ?? '');
        return in_array($role, ['admin', 'superadmin', 'staff']) || str_starts_with($role, 'supera');
    }

    public function isSuspended(): bool
    {
        return (bool) $this->is_suspended;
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
