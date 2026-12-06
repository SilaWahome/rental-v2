<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesapalTransaction extends Model
{
    protected $fillable = [
        'merchant_reference',
        'pesapal_tracking_id',
        'tenant_id',
        'invoice_id',
        'amount',
        'currency',
        'status', // 'pending', 'completed', 'failed'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
