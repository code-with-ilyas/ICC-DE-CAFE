<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class OnlineOrder extends Model
{
    protected $table = 'online_orders';

    protected $fillable = [
        'order_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'order_type',
        'table_number',
        'delivery_address',
        'special_instructions',
        'subtotal',
        'tax',
        'delivery_charge',
        'discount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'ordered_at',
        'confirmed_at',
        'preparing_at',
        'ready_at',
        'completed_at',
        'cancelled_at',
        'processed_by',
        'cancellation_reason'
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'preparing_at' => 'datetime',
        'ready_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // CORRECT relationship - each order has many items
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id')
                    ->where('order_source', 'online');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getOrderedAtAttribute($value)
    {
        if ($value) {
            return $value instanceof Carbon ? $value : Carbon::parse($value);
        }
        return $this->created_at instanceof Carbon ? $this->created_at : Carbon::parse($this->created_at);
    }

    public function getFormattedOrderDateAttribute()
    {
        $orderedAt = $this->ordered_at;
        if ($orderedAt) {
            return $orderedAt->format('M d, Y h:i A');
        }
        return 'N/A';
    }

    public function getOrderTimeAttribute()
    {
        $orderedAt = $this->ordered_at;
        if ($orderedAt) {
            return $orderedAt->format('h:i A');
        }
        return 'N/A';
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rs ' . number_format($this->total_amount, 2);
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'status-pending',
            'confirmed' => 'status-confirmed',
            'preparing' => 'status-preparing',
            'ready' => 'status-ready',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
        ];
        return $classes[$this->order_status] ?? 'status-pending';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'preparing' => 'primary',
            'ready' => 'success',
            'completed' => 'secondary',
            'cancelled' => 'danger',
        ];
        return $colors[$this->order_status] ?? 'secondary';
    }

    public function updateStatus($status, $userId = null)
    {
        $oldStatus = $this->order_status;
        $this->order_status = $status;

        switch ($status) {
            case 'confirmed':
                if (!$this->confirmed_at) $this->confirmed_at = now();
                break;
            case 'preparing':
                if (!$this->preparing_at) $this->preparing_at = now();
                break;
            case 'ready':
                if (!$this->ready_at) $this->ready_at = now();
                break;
            case 'completed':
                if (!$this->completed_at) $this->completed_at = now();
                break;
            case 'cancelled':
                if (!$this->cancelled_at) $this->cancelled_at = now();
                break;
        }

        if ($userId) {
            $this->processed_by = $userId;
        }

        $this->save();

        if (class_exists(OnlineOrderStatusHistory::class)) {
            OnlineOrderStatusHistory::create([
                'order_id' => $this->id,
                'old_status' => $oldStatus,
                'new_status' => $status,
                'changed_by' => $userId,
                'changed_at' => now()
            ]);
        }
        return $this;
    }

    public function isCancellable()
    {
        return !in_array($this->order_status, ['completed', 'cancelled']);
    }

    public function isEditable()
    {
        return in_array($this->order_status, ['pending', 'confirmed']);
    }

    public function getStatusTimelineAttribute()
    {
        $timeline = [];
        $statuses = ['confirmed', 'preparing', 'ready', 'completed'];
        $labels = ['Confirmed', 'Preparing', 'Ready', 'Completed'];
        foreach ($statuses as $index => $status) {
            $dateField = $status . '_at';
            $timeline[] = [
                'status' => $status,
                'label' => $labels[$index],
                'completed' => !is_null($this->$dateField),
                'datetime' => $this->$dateField,
                'formatted_date' => $this->$dateField ? $this->$dateField->format('M d, Y h:i A') : null
            ];
        }
        return $timeline;
    }

    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }

    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('ordered_at', today());
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('order_status', $status);
    }

    public function scopeActive($query)
    {
        return $query->where('order_status', '!=', 'cancelled');
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (!$order->ordered_at) {
                $order->ordered_at = now();
            }
            if (!$order->order_number) {
                $order->order_number = self::generateOrderNumber();
            }
        });

        static::created(function ($order) {
            if (!$order->order_id) {
                $order->order_id = $order->id;
                $order->saveQuietly();
            }
        });
    }

    public static function generateOrderNumber()
    {
        $prefix = 'ONLINE';
        $date = now()->format('Ymd');
        
        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder && preg_match('/' . $prefix . '-' . $date . '-(\d+)/', $lastOrder->order_number, $matches)) {
            $lastNumber = intval($matches[1]);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . '-' . $date . '-' . $newNumber;
    }
}