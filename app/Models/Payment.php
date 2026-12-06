<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use BelongsToClient;

    protected $fillable = ['client_id', 'invoice_id', 'tenant_id', 'amount', 'payment_method', 'reference', 'payment_date'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    protected static function booted()
    {
        static::creating(function ($payment) {
            if (!$payment->tenant_id && $payment->invoice_id) {
                $payment->tenant_id = $payment->invoice->tenant_id;
            }
        });

        static::created(function ($payment) {
            if (!\App\Models\PaymentAllocation::where('payment_id', $payment->id)->exists()) {
                $invoice = $payment->invoice;
                $type = 'regular';
                if ($invoice) {
                    $latestInvoice = \App\Models\Invoice::where('tenant_id', $payment->tenant_id)->orderBy('id', 'desc')->first();
                    if ($latestInvoice && $latestInvoice->id !== $invoice->id) {
                        $mInv = $invoice->month;
                        $invMVal = is_numeric($mInv) ? (int)$mInv : (int)date('m', strtotime($mInv ?: 'january'));
                        $invTime = ($invoice->year * 12) + $invMVal;

                        $mLat = $latestInvoice->month;
                        $latestMVal = is_numeric($mLat) ? (int)$mLat : (int)date('m', strtotime($mLat ?: 'january'));
                        $latestTime = ($latestInvoice->year * 12) + $latestMVal;

                        if ($invTime < $latestTime) {
                            $type = 'arrears';
                        }
                    }

                    \App\Models\PaymentAllocation::create([
                        'tenant_id' => $payment->tenant_id,
                        'payment_id' => $payment->id,
                        'invoice_id' => $invoice->id,
                        'amount' => $payment->amount,
                        'type' => $type,
                        'month' => $invoice->month,
                        'year' => $invoice->year,
                    ]);
                }
            }
        });

        static::saved(function ($payment) {
            $payment->invoice?->updateStatus();
        });

        static::deleted(function ($payment) {
            $payment->invoice?->updateStatus();
        });
    }
}
