<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Filament\Models\Contracts\HasTenants;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Tenant extends Authenticatable implements FilamentUser, HasTenants
{
    use HasUuids, BelongsToClient;

    public function getTenants(Panel $panel): array|Collection
    {
        return collect([$this]);
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->id === $tenant->id;
    }

    protected $fillable = [
        'client_id',
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'id_number',
        'house_id',
        'password',
        'date_admitted',
        'lease_provider',
        'uuid',
        'photo',
        'tenant_id',
        'telegram_chat_id',
        'next_of_kin_name',
        'next_of_kin_id',
        'next_of_kin_phone',
        'next_of_kin_residence'
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected static function booted()
    {
        static::creating(function ($tenant) {
            if (empty($tenant->uuid)) {
                $tenant->uuid = (string) Str::uuid();
            }
            $tenant->name = trim("{$tenant->first_name} {$tenant->last_name}");
        });

        static::created(function ($tenant) {
            if ($tenant->house_id) {
                $tenant->house->update(['status' => 'occupied']);
            }
        });

        static::updating(function ($tenant) {
            $tenant->name = trim("{$tenant->first_name} {$tenant->last_name}");
            
            if ($tenant->isDirty('house_id')) {
                $oldHouseId = $tenant->getOriginal('house_id');
                if ($oldHouseId) {
                    House::find($oldHouseId)?->update(['status' => 'vacant']);
                }
            }
        });

        static::updated(function ($tenant) {
            if ($tenant->isDirty('house_id') && $tenant->house_id) {
                $tenant->house->update(['status' => 'occupied']);
            }
        });

        static::deleted(function ($tenant) {
            if ($tenant->house_id) {
                $tenant->house->update(['status' => 'vacant']);
            }
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'tenant';
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'tenant_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function waterGarbages(): HasMany
    {
        return $this->hasMany(WaterGarbage::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        return Storage::url($this->photo);
    }
    public function paymentReceipts(): HasMany
    {
        return $this->hasMany(PaymentReceipt::class);
    }

    public function paymentAllocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function pesapalTransactions(): HasMany
    {
        return $this->hasMany(PesapalTransaction::class);
    }

    public function paystackTransactions(): HasMany
    {
        return $this->hasMany(PaystackTransaction::class);
    }

    public function getArrearsBreakdown(): Collection
    {
        return $this->invoices()
            ->whereIn('status', ['unpaid', 'partial'])
            ->get()
            ->map(function ($invoice) {
                $totalPaid = $invoice->payments()->sum('amount');
                $utilities = $invoice->getUtilities();
                $totalDue = $invoice->amount + ($utilities?->total_amount ?? 0);
                $balance = max(0, $totalDue - $totalPaid);
                return (object)[
                    'invoice_id' => $invoice->id,
                    'month' => $invoice->month,
                    'year' => $invoice->year,
                    'amount' => $totalDue,
                    'paid' => $totalPaid,
                    'balance' => $balance,
                ];
            })->filter(fn($item) => $item->balance > 0)->values();
    }

    public function getOverpaymentBalance(): float
    {
        return (float) $this->paymentAllocations()
            ->where('type', 'overpayment')
            ->sum('amount');
    }

    public function isSuspended(): bool
    {
        // For now, tenants (residents) don't have a suspension flag in DB.
        // We can add it later if needed.
        return false;
    }

    public function isAdmin(): bool
    {
        return false;
    }
}
