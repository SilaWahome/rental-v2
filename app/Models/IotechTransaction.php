<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IotechTransaction extends Model
{
    use BelongsToClient;

    protected $fillable = [
        'reference',
        'iotech_transaction_id',
        'client_id',
        'tenant_id',
        'invoice_id',
        'booking_id',
        'payer_phone',
        'payer_name',
        'category',
        'gross_amount',
        'platform_fee',
        'net_amount',
        'currency',
        'status',
        'initiated_by',
        'raw_response',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'raw_response' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
