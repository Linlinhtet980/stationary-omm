<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'type_id', 'name', 'slug', 'price', 'stock_quantity',
        'description', 'image', 'is_new', 'is_popular', 'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_new' => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function inStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function formattedPrice(): string
    {
        return 'MMK ' . number_format($this->price, 0);
    }
}
