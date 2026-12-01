<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TvChannel extends Model
{
    use HasFactory;

    protected $fillable = [
        "code",
        "name",
        "commission_rate",
        "is_active",
        "notes",
    ];

    protected $casts = [
        "commission_rate" => "decimal:2",
        "is_active" => "boolean",
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(BroadcastSchedule::class, "tv_channel_id");
    }

    public function getCtrPercentageAttribute(): float
    {
        $impressions = (int) $this->schedules()->sum("impressions");
        if ($impressions <= 0) {
            return 0.0;
        }

        $clicks = (int) $this->schedules()->sum("clicks");

        return round(($clicks / $impressions) * 100, 2);
    }

public function orders()
{
    return $this->hasMany(\App\Models\Order::class, "tv_channel_id");
}
}
