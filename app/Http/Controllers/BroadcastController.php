<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BroadcastSchedule;
use App\Models\Product;
use App\Models\TvChannel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BroadcastController extends Controller
{
    public function index(): View
    {
        $schedules = BroadcastSchedule::query()
            ->with(["channel", "product"])
            ->orderByDesc("broadcast_date")
            ->orderByDesc("start_time")
            ->paginate(20);

        $channels = TvChannel::query()
            ->orderBy("name")
            ->get();

        $products = Product::query()
            ->orderBy("name")
            ->get();

        $totalImpressions = (int) BroadcastSchedule::sum("impressions");
        $totalClicks = (int) BroadcastSchedule::sum("clicks");
        $avgCtr = $totalImpressions > 0
            ? round(($totalClicks / $totalImpressions) * 100, 2)
            : 0.0;

        return view("modules.broadcast", compact(
            "schedules",
            "channels",
            "products",
            "totalImpressions",
            "totalClicks",
            "avgCtr"
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "tv_channel_id" => ["required", "integer", "exists:tv_channels,id"],
            "product_id" => ["nullable", "integer", "exists:products,id"],
            "program_title" => ["required", "string", "max:180"],
            "broadcast_date" => ["required", "date"],
            "start_time" => ["required", "date_format:H:i"],
            "end_time" => ["required", "date_format:H:i", "after:start_time"],
            "impressions" => ["nullable", "integer", "min:0"],
            "clicks" => ["nullable", "integer", "min:0"],
            "rundown_notes" => ["nullable", "string"],
        ]);

        DB::transaction(function () use ($validated) {
            $schedule = BroadcastSchedule::create([
                "tv_channel_id" => $validated["tv_channel_id"],
                "product_id" => $validated["product_id"] ?? null,
                "program_title" => $validated["program_title"],
                "broadcast_date" => $validated["broadcast_date"],
                "start_time" => $validated["start_time"] . ":00",
                "end_time" => $validated["end_time"] . ":00",
                "impressions" => (int) ($validated["impressions"] ?? 0),
                "clicks" => (int) ($validated["clicks"] ?? 0),
                "rundown_notes" => $validated["rundown_notes"] ?? null,
            ]);

            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "broadcast.schedule_created",
                "payload" => [
                    "schedule_id" => $schedule->id,
                    "tv_channel_id" => (int) $validated["tv_channel_id"],
                    "program_title" => $validated["program_title"],
                    "broadcast_date" => $validated["broadcast_date"],
                ],
            ]);
        });

        return redirect()
            ->route("modules.broadcast.index")
            ->with("status", "Jadwal siaran TV berhasil ditambahkan.");
    }
}
