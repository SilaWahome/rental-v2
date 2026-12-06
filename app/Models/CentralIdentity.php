<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CentralIdentity extends Model
{
    protected $connection = 'mysql'; // Force central database connection

    protected $fillable = [
        'email',
        'target_panel',
        'tenant_id',
        'redirect_domain',
    ];
}
