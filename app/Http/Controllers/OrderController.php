<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(): View
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $recentOrders = Order::with('items.product')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('orders.create', compact('products', 'recentOrders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $product = Product::query()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $qty = (int) $validated['quantity'];

            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => "Produk {$product->sku} sedang tidak aktif.",
                ]);
            }

            if ($product->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->sku} tidak mencukupi (tersedia: {$product->stock}, diminta: {$qty}).",
                ]);
            }

            $userId = $request->user()?->id ?? User::query()->value('id');
            if (! $userId) {
                throw ValidationException::withMessages([
                    'product_id' => 'User pemesan tidak ditemukan.',
                ]);
            }

            $unitPrice = (float) $product->price;
            $totalAmount = round($unitPrice * $qty, 2);
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));

            $order = Order::create([
                'user_id' => $userId,
                'vendor_id' => $product->vendor_id,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total_amount' => $totalAmount,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
            ]);

            $product->decrement('stock', $qty);

            StockMovement::create([
                'product_id' => $product->id,
                'delta' => -$qty,
                'reason' => "Order #{$order->order_number}",
            ]);

            return $order;
        });

        return redirect()
            ->route('orders.create')
            ->with('status', "Order {$order->order_number} berhasil dibuat dan stok diperbarui.");
    }

    public function cancel(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'order' => "Order {$lockedOrder->order_number} sudah dibatalkan sebelumnya.",
                ]);
            }

            foreach ($lockedOrder->items as $item) {
                $product = Product::query()
                    ->whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $qty = (int) $item->quantity;
                $product->increment('stock', $qty);

                StockMovement::create([
                    'product_id' => $product->id,
                    'delta' => $qty,
                    'reason' => "Cancel Order #{$lockedOrder->order_number}",
                ]);
            }

            $lockedOrder->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('orders.create')
            ->with('status', "Order {$order->order_number} dibatalkan dan stok dikembalikan.");
    }
}
