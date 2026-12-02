<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
protected $fillable = [
    'user_id',
    'product_id',
    'movement_type',
    'delta',
    'reason',
    'reference_code',
    'notes',
];

protected $casts = [
    'delta' => 'integer',
];

public function product(): BelongsTo
{
    return $this->belongsTo(Product::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
}