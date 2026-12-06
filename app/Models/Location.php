<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'image', 'amenities', 'tenant_id'];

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
