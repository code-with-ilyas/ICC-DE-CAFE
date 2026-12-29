<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ Yeh line add karo

class Order extends Model
{
    use HasFactory, SoftDeletes; // ✅ SoftDeletes add karo

    protected $fillable = [
        'customer_name',
        'waiter_name',
        'table_number',
        'order_type',
        'payment_method',
        'payment_status',
        'total_amount',
        'cash_received',
        'change_returned',
        'discount',
        'subtotal',
        'tax_amount',
        'service_charge_amount',
        'total_discount',
        'global_discount_percent',
        'printed',
        'kitchen_status',
        'kitchen_started_at',
        'kitchen_ready_at',
        'cashier_shift_id',
    ];

    protected $casts = [
        'printed' => 'boolean',
        'kitchen_started_at' => 'datetime',
        'kitchen_ready_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /** Counter manual status: new -> kitchen -> ready/served -> closed. */
    public function counterStatus(): string
    {
        return match ($this->kitchen_status) {
            'preparing' => 'kitchen',
            'ready', 'served' => 'ready',
            'closed' => 'closed',
            default => 'new',
        };
    }

    public function shift()
    {
        return $this->belongsTo(CashierShift::class, 'cashier_shift_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function getBusinessDayOrders($cutoffHour = null)
    {
        if ($cutoffHour === null) {
            $cutoffHour = (int) CafeSetting::get('business_day_cutoff_hour', 1);
        }

        $now = now();

        if ($now->hour < $cutoffHour) {
            $businessDay = $now->copy()->subDay();
        } else {
            $businessDay = $now->copy();
        }

        $startDate = $businessDay->copy()->startOfDay()->addHours($cutoffHour);
        $endDate = $businessDay->copy()->addDay()->startOfDay()->addHours($cutoffHour);

        return self::where('created_at', '>=', $startDate)
            ->where('created_at', '<', $endDate);
    }
}
