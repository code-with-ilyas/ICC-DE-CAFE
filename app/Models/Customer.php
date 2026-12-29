<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'loyalty_points',
        'credit_balance',
        'notes',
    ];

    protected $casts = [
        'loyalty_points' => 'integer',
        'credit_balance' => 'float',
    ];
}
