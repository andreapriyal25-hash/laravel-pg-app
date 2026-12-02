<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
protected $fillable = [
    'category_id',
    'vendor_id',
    'sku',
    'name',
    'unit',
    'description',
    'price',
    'cost_price',
    'stock',
    'min_stock',
    'rack_location',
    'is_active',
    'notes',
];

protected $casts = [
    'price' => 'decimal:2',
    'cost_price' => 'decimal:2',
    'stock' => 'integer',
    'min_stock' => 'integer',
    'is_active' => 'boolean',
];

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

public function vendor(): BelongsTo
{
    return $this->belongsTo(Vendor::class);
}

public function orderItems(): HasMany
{
    return $this->hasMany(OrderItem::class);
}

public function stockMovements(): HasMany
{
    return $this->hasMany(StockMovement::class);
}

public function hasStock(int $qty): bool
{
    return $qty > 0 && $this->is_active && $this->stock >= $qty;
}
}