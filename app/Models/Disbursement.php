<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disbursement extends Model
{
    use BelongsToClient;

    protected $fillable = [
        'reference',
        'iotech_transaction_id',
        'client_id',
        'user_id',
        'recipient_phone',
        'recipient_name',
        'amount',
        'currency',
        'status',
        'notes',
        'raw_response',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'raw_response' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
