<?php

namespace App\Models\Concerns;

use App\Models\Client;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToClient
{
    public static function bootBelongsToClient(): void
    {
        static::creating(function ($model) {
            if (empty($model->client_id)) {
                $tenant = Filament::getTenant();
                if ($tenant instanceof Client) {
                    $model->client_id = $tenant->id;
                }
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
