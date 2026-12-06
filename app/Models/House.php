<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use BelongsToClient;

    protected $fillable = ['client_id', 'location_id', 'house_number', 'type', 'property_category', 'shop_name', 'floor_area_sqm', 'rent', 'status', 'image', 'gallery', 'description', 'is_airbnb', 'is_hotel', 'tenant_id', 'is_selling', 'sale_currency', 'sale_price'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    protected $casts = [
        'gallery' => 'array',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * Get the URL for the house image.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return \Illuminate\Support\Facades\Storage::url($this->image);
        }

        if ($this->gallery && count($this->gallery) > 0) {
            return \Illuminate\Support\Facades\Storage::url($this->gallery[0]);
        }

        // Return a premium placeholder based on the house ID or loop index
        $premiumImages = ['assets/luxury_1.png', 'assets/luxury_2.png', 'assets/luxury_3.png', 'assets/house_1.png'];
        return asset($premiumImages[$this->id % 4] ?? 'assets/luxury_1.png');
    }
}
