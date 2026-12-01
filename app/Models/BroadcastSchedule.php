<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BroadcastSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        "tv_channel_id",
        "product_id",
        "program_title",
        "broadcast_date",
        "start_time",
        "end_time",
        "impressions",
        "clicks",
        "rundown_notes",
    ];

    protected $casts = [
        "broadcast_date" => "date",
        "impressions" => "integer",
        "clicks" => "integer",
    ];

    public function channel(): BelongsTo
    {
        return $this->belongsTo(TvChannel::class, "tv_channel_id");
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, "product_id");
    }

    public function getCtrPercentageAttribute(): float
    {
        $impressions = (int) ($this->impressions ?? 0);
        if ($impressions <= 0) {
            return 0.0;
        }

        $clicks = (int) ($this->clicks ?? 0);

        return round(($clicks / $impressions) * 100, 2);
    }
}
