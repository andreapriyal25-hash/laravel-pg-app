<?php

namespace App\Http\Controllers;

use App\Models\BroadcastSchedule;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\TvChannel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
public function create(): View
{
    $products = Product::with("category")
        ->where("is_active", true)
        ->orderBy("name")
        ->get();

    $tvChannels = TvChannel::where("is_active", true)
        ->orderBy("code")
        ->get();

    $schedules = BroadcastSchedule::with("channel")
        ->orderByDesc("broadcast_date")
        ->orderBy("start_time")
        ->limit(50)
        ->get();

    $recentOrders = Order::with(["items.product", "tvChannel", "broadcastSchedule"])
        ->orderByDesc("id")
        ->limit(15)
        ->get();

    return view("orders.create", compact("products", "tvChannels", "schedules", "recentOrders"));
}

public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        "product_id" => ["required", "integer", "exists:products,id"],
        "quantity" => ["required", "integer", "min:1"],
        "tv_channel_id" => ["nullable", "integer", "exists:tv_channels,id"],
        "broadcast_schedule_id" => ["nullable", "integer", "exists:broadcast_schedules,id"],
        "status" => ["nullable", "string", Rule::in(["booked", "paid", "pending"])],
        "ordered_at" => ["nullable", "date"],
        "customer_name" => ["nullable", "string", "max:150"],
        "phone_primary" => ["nullable", "string", "max:40"],
        "phone_secondary" => ["nullable", "string", "max:40"],
        "customer_address" => ["nullable", "string", "max:1000"],
        "destination" => ["nullable", "string", "max:150"],
        "shipping_cost" => ["nullable", "numeric", "min:0"],
        "tv_fee" => ["nullable", "numeric", "min:0"],
        "hpp_amount" => ["nullable", "numeric", "min:0"],
        "payment_method" => ["nullable", "string", "max:50"],
        "expedition" => ["nullable", "string", "max:80"],
        "transfer_info" => ["nullable", "string", "max:255"],
        "tracking_number" => ["nullable", "string", "max:100"],
        "expired_at" => ["nullable", "date"],
        "remark" => ["nullable", "string", "max:1000"],
    ]);

    $order = DB::transaction(function () use ($validated, $request) {
        $product = Product::query()
            ->whereKey($validated["product_id"])
            ->lockForUpdate()
            ->firstOrFail();

        $qty = (int) $validated["quantity"];

        if (! $product->is_active) {
            throw ValidationException::withMessages([
                "product_id" => "Produk {$product->sku} sedang tidak aktif.",
            ]);
        }

        if ($product->stock < $qty) {
            throw ValidationException::withMessages([
                "quantity" => "Stok {$product->sku} tidak mencukupi (tersedia: {$product->stock}, diminta: {$qty}).",
            ]);
        }

        $channelId = $validated["tv_channel_id"] ?? null;
        $scheduleId = $validated["broadcast_schedule_id"] ?? null;

        if ($scheduleId && ! $channelId) {
            $schedule = BroadcastSchedule::find($scheduleId);
            $channelId = $schedule?->tv_channel_id;
        }

        $userId = $request->user()?->id ?? User::query()->value("id");
        if (! $userId) {
            throw ValidationException::withMessages([
                "product_id" => "User pemesan tidak ditemukan.",
            ]);
        }

        $unitPrice = (float) $product->price;
        $shippingCost = round((float) ($validated["shipping_cost"] ?? 0), 2);
        $tvFee = round((float) ($validated["tv_fee"] ?? 0), 2);
        $defaultHpp = round(((float) ($product->cost_price ?? 0)) * $qty, 2);
        $hppAmount = array_key_exists("hpp_amount", $validated) && $validated["hpp_amount"] !== null && $validated["hpp_amount"] !== ""
            ? round((float) $validated["hpp_amount"], 2)
            : $defaultHpp;
        $totalAmount = round(($unitPrice * $qty) + $shippingCost, 2);
        $orderNumber = "ORD-" . strtoupper(Str::random(10));
        $initialStatus = $validated["status"] ?? "booked";
        $settlementStatus = $initialStatus === "paid" ? "paid" : "booked";

        $order = Order::create([
            "user_id" => $userId,
            "vendor_id" => $product->vendor_id,
            "tv_channel_id" => $channelId,
            "broadcast_schedule_id" => $scheduleId,
            "order_number" => $orderNumber,
            "ordered_at" => ! empty($validated["ordered_at"]) ? $validated["ordered_at"] : now(),
            "customer_name" => $validated["customer_name"] ?? null,
            "phone_primary" => $validated["phone_primary"] ?? null,
            "phone_secondary" => $validated["phone_secondary"] ?? null,
            "customer_address" => $validated["customer_address"] ?? null,
            "destination" => $validated["destination"] ?? null,
            "status" => $initialStatus,
            "settlement_status" => $settlementStatus,
            "total_amount" => $totalAmount,
            "shipping_cost" => $shippingCost,
            "tv_fee" => $tvFee,
            "hpp_amount" => $hppAmount,
            "payment_method" => $validated["payment_method"] ?? null,
            "expedition" => $validated["expedition"] ?? null,
            "transfer_info" => $validated["transfer_info"] ?? null,
            "tracking_number" => $validated["tracking_number"] ?? null,
            "expired_at" => ! empty($validated["expired_at"]) ? $validated["expired_at"] : null,
            "remark" => $validated["remark"] ?? null,
        ]);

        OrderItem::create([
            "order_id" => $order->id,
            "product_id" => $product->id,
            "quantity" => $qty,
            "unit_price" => $unitPrice,
        ]);

        $product->decrement("stock", $qty);

        StockMovement::create([
            "user_id" => $userId,
            "product_id" => $product->id,
            "movement_type" => "order_out",
            "delta" => -$qty,
            "reason" => "Order #{$order->order_number} (" . strtoupper($initialStatus) . ")",
            "reference_code" => $order->order_number,
        ]);

        return $order;
    });

    return redirect()
        ->route("orders.create")
        ->with("status", "Order {$order->order_number} berhasil dibuat dengan status " . strtoupper($order->status) . ".");
}

public function markPaid(Order $order): RedirectResponse
{
    DB::transaction(function () use ($order) {
        $lockedOrder = Order::query()
            ->whereKey($order->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedOrder->status === "cancelled") {
            throw ValidationException::withMessages([
                "order" => "Order {$lockedOrder->order_number} yang sudah dibatalkan tidak dapat ditandai Paid.",
            ]);
        }

        $lockedOrder->update([
            "status" => "paid",
            "settlement_status" => "paid",
        ]);
    });

    return redirect()
        ->route("orders.create")
        ->with("status", "Order {$order->order_number} berhasil ditandai PAID.");
}

public function cancel(Order $order): RedirectResponse
{
    DB::transaction(function () use ($order) {
        $lockedOrder = Order::query()
            ->with("items")
            ->whereKey($order->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedOrder->status === "cancelled") {
            throw ValidationException::withMessages([
                "order" => "Order {$lockedOrder->order_number} sudah dibatalkan sebelumnya.",
            ]);
        }

        foreach ($lockedOrder->items as $item) {
            $product = Product::query()
                ->whereKey($item->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $qty = (int) $item->quantity;
            $product->increment("stock", $qty);

            StockMovement::create([
                "user_id" => auth()->id(),
                "product_id" => $product->id,
                "movement_type" => "order_cancel_in",
                "delta" => $qty,
                "reason" => "Cancel Order #{$lockedOrder->order_number}",
                "reference_code" => $lockedOrder->order_number,
            ]);
        }

        $lockedOrder->update([
            "status" => "cancelled",
        ]);
    });

    return redirect()
        ->route("orders.create")
        ->with("status", "Order {$order->order_number} dibatalkan dan stok dikembalikan.");
}
}
