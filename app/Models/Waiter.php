<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Waiter extends Model
{
    protected $fillable = ['name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Active waiters for order select; empty before migration runs. */
    public static function activeForSelect()
    {
        if (! Schema::hasTable('waiters')) {
            return collect();
        }

        return static::active()->orderBy('name')->get(['id', 'name']);
    }
}
