<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use App\Models\WaterGarbage;

class Invoice extends Model
{
    use BelongsToClient;

    protected $fillable = ['client_id', 'tenant_id', 'month', 'year', 'amount', 'status', 'notes'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getUtilities()
    {
        $m = $this->month;
        if (is_numeric($m)) {
            $monthNumeric = str_pad($m, 2, '0', STR_PAD_LEFT);
            $monthName = date('F', mktime(0, 0, 0, (int)$m, 10));
        } else {
            $monthName = ucfirst(strtolower($m));
            $monthNumeric = date('m', strtotime($m));
        }

        return WaterGarbage::where('tenant_id', $this->tenant_id)
            ->whereIn('month', [$monthName, $monthNumeric])
            ->where('year', $this->year)
            ->first();
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function updateStatus()
    {
        $totalPaid = $this->total_paid;
        $totalDue = $this->amount + ($this->getUtilities()?->total_amount ?? 0);

        if ($totalPaid >= $totalDue) {
            $this->status = 'paid';
        } elseif ($totalPaid > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'unpaid';
        }

        $this->save();
    }
}
