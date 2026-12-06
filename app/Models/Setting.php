<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'favicon',
        'phone',
        'email',
        'address',
        'currency',
        'tax_type',
    ];
}
