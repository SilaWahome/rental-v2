<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaterGarbage extends Model
{
    use BelongsToClient;

    protected $table = 'utilities';

    protected $fillable = [
        'client_id',
        'tenant_id',
        'month',
        'year',
        'water_start_units',
        'water_end_units',
        'water_rate',
        'garbage_fee',
        'total_amount',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            $usage = max(0, $item->water_end_units - $item->water_start_units);
            $waterTotal = $usage * $item->water_rate;
            $item->total_amount = $waterTotal + $item->garbage_fee;
        });
    }
}
