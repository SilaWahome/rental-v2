<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use BelongsToClient;

    protected $fillable = ['client_id', 'name', 'image', 'amenities', 'tenant_id'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    protected $casts = [
        'amenities' => 'array',
    ];

    public function houses()
    {
        return $this->hasMany(House::class);
    }
}
