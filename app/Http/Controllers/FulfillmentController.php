<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FulfillmentController extends Controller
{
    public function index(): View
    {
        $shipments = Shipment::query()
            ->with("order.tvChannel")
            ->latest()
            ->paginate(20);

        $orders = Order::query()
            ->with("tvChannel")
            ->where("status", "!=", "cancelled")
            ->latest()
            ->get();

        $products = Product::query()
            ->orderBy("name")
            ->get();

        $movements = StockMovement::query()
            ->with("product")
            ->latest()
            ->limit(20)
            ->get();

        return view("modules.fulfillment", compact(
            "shipments",
            "orders",
            "products",
            "movements"
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "order_id" => ["required", "integer", "exists:orders,id"],
            "product_id" => ["nullable", "integer", "exists:products,id"],
            "qty" => ["nullable", "integer", "min:1"],
            "tracking_number" => ["required", "string", "max:100"],
            "status" => ["required", "in:packed,shipped,delivered,returned"],
        ]);

        DB::transaction(function () use ($validated) {
            $shipment = Shipment::create([
                "order_id" => $validated["order_id"],
                "tracking_number" => $validated["tracking_number"],
                "status" => $validated["status"],
            ]);

            $movementId = null;
            if (! empty($validated["product_id"]) && ! empty($validated["qty"])) {
                $delta = $validated["status"] === "returned"
                    ? (int) $validated["qty"]
                    : -abs((int) $validated["qty"]);

                $movement = StockMovement::create([
                    "product_id" => $validated["product_id"],
                    "delta" => $delta,
                    "reason" => "fulfillment:" . $validated["status"] . ":order#" . $validated["order_id"],
                ]);
                $movementId = $movement->id;

                $product = Product::find($validated["product_id"]);
                if ($product && isset($product->stock)) {
                    $product->increment("stock", $delta);
                }
            }

            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "fulfillment.shipment_recorded",
                "payload" => [
                    "shipment_id" => $shipment->id,
                    "order_id" => (int) $validated["order_id"],
                    "tracking_number" => $validated["tracking_number"],
                    "status" => $validated["status"],
                    "stock_movement_id" => $movementId,
                ],
            ]);
        });

        return redirect()
            ->route("modules.fulfillment.index")
            ->with("status", "Data pengiriman dan mutasi stok berhasil dicatat.");
    }
}
