<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        "user_id",
        "vendor_id",
        "tv_channel_id",
        "broadcast_schedule_id",
        "order_number",
        "status",
        "total_amount",
    "ordered_at",
    "customer_name",
    "phone_primary",
    "phone_secondary",
    "customer_address",
    "destination",
    "shipping_cost",
    "tv_fee",
    "hpp_amount",
    "payment_method",
    "settlement_status",
    "expedition",
    "transfer_info",
    "tracking_number",
    "expired_at",
    "remark",
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function tvChannel(): BelongsTo
    {
        return $this->belongsTo(TvChannel::class, "tv_channel_id");
    }

    public function broadcastSchedule(): BelongsTo
    {
        return $this->belongsTo(BroadcastSchedule::class, "broadcast_schedule_id");
    }

public function payments()
{
    return $this->hasMany(\App\Models\Payment::class, "order_id");
}
}
