<?php

namespace App\Http\Controllers;

use App\Models\TvChannel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TvChannelController extends Controller
{
    public function index(): View
    {
        $channels = TvChannel::withCount("schedules")
            ->withSum("schedules", "impressions")
            ->withSum("schedules", "clicks")
            ->orderBy("code")
            ->get();

        return view("tv_channels.index", compact("channels"));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "code" => ["required", "string", "max:32", "unique:tv_channels,code"],
            "name" => ["required", "string", "max:120"],
            "commission_rate" => ["nullable", "numeric", "min:0", "max:100"],
            "is_active" => ["nullable", "boolean"],
            "notes" => ["nullable", "string"],
        ]);

        TvChannel::create([
            "code" => strtoupper(trim($validated["code"])),
            "name" => trim($validated["name"]),
            "commission_rate" => $validated["commission_rate"] ?? 0.00,
            "is_active" => $request->boolean("is_active", true),
            "notes" => $validated["notes"] ?? null,
        ]);

        return redirect()->back()->with("status", "Channel TV berhasil ditambahkan.");
    }

    public function update(Request $request, TvChannel $tvChannel): RedirectResponse
    {
        $validated = $request->validate([
            "code" => ["required", "string", "max:32", "unique:tv_channels,code," . $tvChannel->id],
            "name" => ["required", "string", "max:120"],
            "commission_rate" => ["nullable", "numeric", "min:0", "max:100"],
            "is_active" => ["nullable", "boolean"],
            "notes" => ["nullable", "string"],
        ]);

        $tvChannel->update([
            "code" => strtoupper(trim($validated["code"])),
            "name" => trim($validated["name"]),
            "commission_rate" => $validated["commission_rate"] ?? 0.00,
            "is_active" => $request->boolean("is_active", false),
            "notes" => $validated["notes"] ?? null,
        ]);

        return redirect()->back()->with("status", "Channel TV berhasil diperbarui.");
    }

    public function destroy(TvChannel $tvChannel): RedirectResponse
    {
        $tvChannel->delete();

        return redirect()->back()->with("status", "Channel TV berhasil dihapus.");
    }
}
