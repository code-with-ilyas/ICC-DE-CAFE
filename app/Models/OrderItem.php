<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'order_source',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the product for this order item
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /**
     * Get the manual order (if order_source is 'manual')
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the online order (if order_source is 'online')
     */
/**
 * Get the online order (if order_source is 'online')
 */
public function onlineOrder(): BelongsTo
{
    return $this->belongsTo(OnlineOrder::class, 'order_id', 'id');
}

    /**
     * Accessor for formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rs ' . number_format($this->price, 2);
    }

    /**
     * Accessor for formatted subtotal
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rs ' . number_format($this->subtotal, 2);
    }

    /**
     * Accessor for item total (alias for subtotal)
     */
    public function getItemTotalAttribute(): float
    {
        return $this->subtotal ?? ($this->price * $this->quantity);
    }

    /**
     * Get product name through relationship
     */
    public function getProductNameAttribute(): string
    {
        return $this->product ? $this->product->name : 'Product #' . $this->product_id;
    }

    /**
     * Update subtotal based on quantity and price
     */
    public function updateSubtotal(): void
    {
        $this->subtotal = $this->price * $this->quantity;
        $this->saveQuietly();
    }

    /**
     * Scope for online orders
     */
    public function scopeOnline($query)
    {
        return $query->where('order_source', 'online');
    }

    /**
     * Scope for manual orders
     */
    public function scopeManual($query)
    {
        return $query->where('order_source', 'manual');
    }

    /**
     * Scope for a specific order
     */
    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * Scope by product
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Boot method to auto-calculate subtotal and set order_source
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto-calculate subtotal before saving
        static::saving(function ($orderItem) {
            if (!$orderItem->subtotal && $orderItem->price && $orderItem->quantity) {
                $orderItem->subtotal = $orderItem->price * $orderItem->quantity;
            }
        });
        
        // Set order_source when creating
        static::creating(function ($orderItem) {
            if (!$orderItem->order_source) {
                $orderItem->order_source = 'online'; // Default to online
            }
        });
    }
}