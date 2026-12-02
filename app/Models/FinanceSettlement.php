<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceSettlement extends Model
{
protected $fillable = [
    'recipient_type',
    'recipient_id',
    'recipient_name',
    'reference_number',
    'amount',
    'status',
    'issued_at',
    'paid_at',
    'notes',
    'created_by',
];

protected $casts = [
    'amount' => 'decimal:2',
    'issued_at' => 'datetime',
    'paid_at' => 'datetime',
];

public function creator(): BelongsTo
{
    return $this->belongsTo(User::class, 'created_by');
}
}