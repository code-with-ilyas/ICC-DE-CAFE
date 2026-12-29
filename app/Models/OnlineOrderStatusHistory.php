<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineOrderStatusHistory extends Model
{
    protected $table = 'online_order_status_histories';
    
    protected $fillable = [
        'order_id',
        'status',
        'notes',
        'changed_by'
    ];
    
    public function order()
    {
        return $this->belongsTo(OnlineOrder::class, 'order_id');
    }
    
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}