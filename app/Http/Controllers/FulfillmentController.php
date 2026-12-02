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
        ->with('order.tvChannel')
        ->latest()
        ->paginate(20);

    $orders = Order::query()
        ->with('tvChannel')
        ->where('status', '!=', 'cancelled')
        ->latest()
        ->get();

    $products = Product::query()
        ->with(['category', 'vendor'])
        ->orderBy('name')
        ->get();

    $movements = StockMovement::query()
        ->with(['product', 'user'])
        ->latest()
        ->limit(30)
        ->get();

    return view('modules.fulfillment', compact(
        'shipments',
        'orders',
        'products',
        'movements'
    ));
}

public function store(Request $request): RedirectResponse
{
    $mode = (string) $request->input('mode', 'shipment');

    if ($mode === 'stock_opname') {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'counted_stock' => ['required', 'integer', 'min:0'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $systemStock = (int) $product->stock;
            $countedStock = (int) $validated['counted_stock'];
            $delta = $countedStock - $systemStock;

            $product->update(['stock' => $countedStock]);

            $movement = StockMovement::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'movement_type' => 'stock_opname',
                'delta' => $delta,
                'reason' => 'stock_opname:system=' . $systemStock . ':counted=' . $countedStock,
                'reference_code' => $validated['reference_code'] ?: ('OPN-' . now()->format('Ymd-His')),
                'notes' => $validated['notes'] ?? null,
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'warehouse.stock_opname.recorded',
                'payload' => [
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'system_stock' => $systemStock,
                    'counted_stock' => $countedStock,
                    'delta' => $delta,
                    'stock_movement_id' => $movement->id,
                ],
            ]);
        });

        return redirect()
            ->route('modules.warehouse.index')
            ->with('status', 'Stock opname berhasil dicatat dan stok barang diperbarui.');
    }

    if ($mode === 'stock_movement') {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'direction' => ['required', 'in:in,out'],
            'qty' => ['required', 'integer', 'min:1'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $qty = (int) $validated['qty'];
            $delta = $validated['direction'] === 'in' ? $qty : -$qty;

            $product->increment('stock', $delta);

            $movement = StockMovement::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'movement_type' => $validated['direction'] === 'in' ? 'stock_in' : 'stock_out',
                'delta' => $delta,
                'reason' => 'warehouse_movement:' . $validated['direction'],
                'reference_code' => $validated['reference_code'] ?: ('MOV-' . now()->format('Ymd-His')),
                'notes' => $validated['notes'] ?? null,
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'warehouse.stock_movement.recorded',
                'payload' => [
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'delta' => $delta,
                    'stock_movement_id' => $movement->id,
                ],
            ]);
        });

        return redirect()
            ->route('modules.warehouse.index')
            ->with('status', 'Pergerakan stok (Stock Movement) berhasil dicatat.');
    }

    $validated = $request->validate([
        'order_id' => ['required', 'integer', 'exists:orders,id'],
        'product_id' => ['nullable', 'integer', 'exists:products,id'],
        'qty' => ['nullable', 'integer', 'min:1'],
        'tracking_number' => ['required', 'string', 'max:100'],
        'status' => ['required', 'in:packed,shipped,delivered,returned'],
    ]);

    DB::transaction(function () use ($validated) {
        $shipment = Shipment::create([
            'order_id' => $validated['order_id'],
            'tracking_number' => $validated['tracking_number'],
            'status' => $validated['status'],
        ]);

        $movementId = null;
        if (! empty($validated['product_id']) && ! empty($validated['qty'])) {
            $delta = $validated['status'] === 'returned'
                ? (int) $validated['qty']
                : -abs((int) $validated['qty']);

            $movement = StockMovement::create([
                'user_id' => auth()->id(),
                'product_id' => $validated['product_id'],
                'movement_type' => $validated['status'] === 'returned' ? 'return_in' : 'shipment_out',
                'delta' => $delta,
                'reason' => 'fulfillment:' . $validated['status'] . ':order#' . $validated['order_id'],
                'reference_code' => $validated['tracking_number'],
            ]);
            $movementId = $movement->id;

            $product = Product::find($validated['product_id']);
            if ($product && isset($product->stock)) {
                $product->increment('stock', $delta);
            }
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'fulfillment.shipment_recorded',
            'payload' => [
                'shipment_id' => $shipment->id,
                'order_id' => (int) $validated['order_id'],
                'tracking_number' => $validated['tracking_number'],
                'status' => $validated['status'],
                'stock_movement_id' => $movementId,
            ],
        ]);
    });

    return redirect()
        ->route('modules.warehouse.index')
        ->with('status', 'Data pengiriman dan mutasi stok berhasil dicatat.');
}
}
