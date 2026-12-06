<?php

namespace App\Models;

use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model implements HasName
{
    protected $table = 'clients';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'country',
        'primary_color',
        'logo',
        'favicon',
        'mobile_money_number',
        'mobile_money_provider',
    ];

    public function getFilamentName(): string
    {
        return $this->name ?: ($this->email ?: $this->id);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'client_user', 'client_id', 'user_id');
    }

    public function houses(): HasMany
    {
        return $this->hasMany(House::class, 'client_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function iotechTransactions(): HasMany
    {
        return $this->hasMany(IotechTransaction::class, 'client_id');
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class, 'client_id');
    }

    // Add mutator to hash password when setting
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = \Illuminate\Support\Facades\Hash::make($value);
        }
    }
}
