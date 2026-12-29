<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'product_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'image',
        'price',
        'is_available',
        'quantity',
    ];

    protected $appends = ['image_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function productStocks(): HasMany
    {
        return $this->hasMany(ProductStock::class, 'product_id', 'product_id');
    }

    public function isAvailableForOnline(): bool
    {
        return (bool) $this->is_available;
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }

    /**
     * Resolve custom uploaded image or smart-mapped dish photo from public/assets/imgs.
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            $cleanPath = ltrim($this->image, '/');
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
            if (file_exists(public_path('uploads/products/' . $cleanPath))) {
                return asset('uploads/products/' . $cleanPath);
            }
        }

        $name = strtolower($this->name ?? '');
        $cat = strtolower($this->category?->name ?? '');

        $file = match (true) {
            str_contains($name, 'nugget') => 'nugets.jpg',
            str_contains($name, 'wing') => 'wings.jpg',
            str_contains($name, 'loaded fries') => '90.jpg',
            str_contains($name, 'fries') => 'french fries.jpg',
            str_contains($name, 'strip') || str_contains($name, 'bros') || str_contains($name, 'crispy') || str_contains($cat, 'chicken') => 'chiken pieces.jpg',
            str_contains($name, 'tikka') => 'pizza.jpg',
            str_contains($name, 'fajita') || str_contains($name, 'kabab') => '11.jpg',
            str_contains($name, 'bbq') => '33.webp',
            str_contains($name, 'crown') => '88.webp',
            str_contains($name, 'pepperoni') || str_contains($name, 'piproni') => '100.webp',
            str_contains($name, 'creamy') || str_contains($name, 'overloaded') => 'delicious-veggie-pizza-freshly-baked-toppings-cheese-mushrooms-peppers-olives_84443-37364.avif',
            str_contains($name, 'cheese lover') || str_contains($name, 'extra topping') => 'images.jpg',
            str_contains($name, 'pizza') || str_contains($name, 'pixxa') || str_contains($cat, 'pizza') => 'pizza.jpg',
            str_contains($name, 'zinger') && str_contains($name, 'cheeze') => 'burger3.jpg',
            str_contains($name, 'zinger') => 'Burger1.jpg',
            str_contains($name, 'double burger') => 'burger2.jpg',
            str_contains($name, 'patty') => 'chiken burger.jpg',
            str_contains($name, 'burger') || str_contains($cat, 'burger') => 'burger4.jpg',
            str_contains($name, 'shawarma') || str_contains($name, 'shwarma') => 'shwarma.jpg',
            str_contains($name, 'club') || str_contains($name, 'sandwich') || str_contains($cat, 'sandwich') => 'club sandwich.jpg',
            str_contains($name, 'roll') || str_contains($cat, 'roll') => 'chicken roll.jpg',
            str_contains($name, 'pasta') || str_contains($name, 'alfredo') => 'alfaredo pasta.jpg',
            str_contains($name, 'manchurian') || str_contains($name, 'rice') => 'rice with manchorian.jpg',
            str_contains($name, 'samosa') => 'samosa.jpg',
            str_contains($name, 'shami') => 'shami cutlas.jpg',
            str_contains($name, 'soup') || str_contains($cat, 'soup') => file_exists(public_path('assets/imgs/soup.jpg')) ? 'soup.jpg' : 'about-section.jpg',
            str_contains($name, 'fresh lime') || str_contains($name, 'lime') => 'blog-4.jpg',
            str_contains($name, 'strawberry') && str_contains($name, 'shake') => 'blog-5.jpg',
            str_contains($name, 'mango') && str_contains($name, 'shake') => 'blog-6.jpg',
            str_contains($name, 'shake') || str_contains($cat, 'shake') => 'ice cream shake.jpg',
            str_contains($name, 'ice cream') || str_contains($name, 'scoop') || str_contains($cat, 'scoop') => 'ice-cream.jpg',
            str_contains($name, 'chai') || str_contains($name, 'coffee') || str_contains($name, 'tea') || str_contains($cat, 'drink') => file_exists(public_path('assets/imgs/hot-drinks.jpg')) ? 'hot-drinks.jpg' : 'blog-4.jpg',
            default => 'GreenBurger.png',
        };

        return asset('assets/imgs/' . $file);
    }
}
