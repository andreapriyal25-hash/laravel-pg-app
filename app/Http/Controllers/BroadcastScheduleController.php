<?php

namespace App\Http\Controllers;

use App\Models\BroadcastSchedule;
use App\Models\Product;
use App\Models\TvChannel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BroadcastScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input("date", now()->toDateString());
        $channelId = $request->input("tv_channel_id");
        $after21 = $request->boolean("after_21");

        $schedules = BroadcastSchedule::with(["channel", "product"])
            ->whereDate("broadcast_date", $date)
            ->when($channelId, fn($q) => $q->where("tv_channel_id", $channelId))
            ->when($after21, fn($q) => $q->whereTime("start_time", ">=", "21:00:00"))
            ->orderBy("start_time")
            ->get();

        $calendarByHour = $schedules->groupBy(function (BroadcastSchedule $item) {
            return substr((string) $item->start_time, 0, 2) . ":00";
        });

        $channels = TvChannel::orderBy("code")->get();
        $products = Product::orderBy("name")->get();

        return view("broadcast_schedules.index", compact(
            "schedules",
            "calendarByHour",
            "channels",
            "products",
            "date",
            "channelId",
            "after21"
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "tv_channel_id" => ["required", "exists:tv_channels,id"],
            "product_id" => ["nullable", "exists:products,id"],
            "program_title" => ["nullable", "string", "max:150"],
            "broadcast_date" => ["required", "date"],
            "start_time" => ["required", "date_format:H:i"],
            "end_time" => ["required", "date_format:H:i", "after:start_time"],
            "impressions" => ["nullable", "integer", "min:0"],
            "clicks" => ["nullable", "integer", "min:0"],
            "rundown_notes" => ["nullable", "string"],
        ]);

        $this->ensureNoOverlap(
            (int) $validated["tv_channel_id"],
            $validated["broadcast_date"],
            $validated["start_time"] . ":00",
            $validated["end_time"] . ":00"
        );

        BroadcastSchedule::create([
            "tv_channel_id" => $validated["tv_channel_id"],
            "product_id" => $validated["product_id"] ?? null,
            "program_title" => $validated["program_title"] ?? null,
            "broadcast_date" => $validated["broadcast_date"],
            "start_time" => $validated["start_time"] . ":00",
            "end_time" => $validated["end_time"] . ":00",
            "impressions" => $validated["impressions"] ?? 0,
            "clicks" => $validated["clicks"] ?? 0,
            "rundown_notes" => $validated["rundown_notes"] ?? null,
        ]);

        return redirect()->back()->with("status", "Jadwal siaran TV berhasil ditambahkan.");
    }

    public function update(Request $request, BroadcastSchedule $broadcastSchedule): RedirectResponse
    {
        $validated = $request->validate([
            "tv_channel_id" => ["required", "exists:tv_channels,id"],
            "product_id" => ["nullable", "exists:products,id"],
            "program_title" => ["nullable", "string", "max:150"],
            "broadcast_date" => ["required", "date"],
            "start_time" => ["required", "date_format:H:i"],
            "end_time" => ["required", "date_format:H:i", "after:start_time"],
            "impressions" => ["nullable", "integer", "min:0"],
            "clicks" => ["nullable", "integer", "min:0"],
            "rundown_notes" => ["nullable", "string"],
        ]);

        $this->ensureNoOverlap(
            (int) $validated["tv_channel_id"],
            $validated["broadcast_date"],
            $validated["start_time"] . ":00",
            $validated["end_time"] . ":00",
            $broadcastSchedule->id
        );

        $broadcastSchedule->update([
            "tv_channel_id" => $validated["tv_channel_id"],
            "product_id" => $validated["product_id"] ?? null,
            "program_title" => $validated["program_title"] ?? null,
            "broadcast_date" => $validated["broadcast_date"],
            "start_time" => $validated["start_time"] . ":00",
            "end_time" => $validated["end_time"] . ":00",
            "impressions" => $validated["impressions"] ?? 0,
            "clicks" => $validated["clicks"] ?? 0,
            "rundown_notes" => $validated["rundown_notes"] ?? null,
        ]);

        return redirect()->back()->with("status", "Jadwal siaran TV berhasil diperbarui.");
    }

    public function destroy(BroadcastSchedule $broadcastSchedule): RedirectResponse
    {
        $broadcastSchedule->delete();

        return redirect()->back()->with("status", "Jadwal siaran TV berhasil dihapus.");
    }

    private function ensureNoOverlap(
        int $channelId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreId = null
    ): void {
        $overlap = BroadcastSchedule::where("tv_channel_id", $channelId)
            ->whereDate("broadcast_date", $date)
            ->when($ignoreId, fn($q) => $q->where("id", "!=", $ignoreId))
            ->where("start_time", "<", $endTime)
            ->where("end_time", ">", $startTime)
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                "start_time" => "Slot jam tayang bentrok dengan jadwal lain pada channel dan tanggal yang sama.",
            ]);
        }
    }
}
