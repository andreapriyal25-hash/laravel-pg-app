<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly AuditService $auditService,
    ) {}

    public function create(array $data, ?Authenticatable $actor = null): Order
    {
        return DB::transaction(function () use ($data, $actor) {
            $order = Order::create([
                'user_id' => $data['user_id'] ?? $actor?->getAuthIdentifier(),
                'vendor_id' => $data['vendor_id'] ?? null,
                'order_number' => $data['order_number'] ?? 'ORD-' . strtoupper(Str::random(10)),
                'status' => $data['status'] ?? 'pending',
                'total_amount' => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::query()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];
                $unitPrice = (float) ($item['unit_price'] ?? $product->price);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ]);

                $this->stockService->adjust(
                    $product,
                    -$quantity,
                    "Order #{$order->order_number}"
                );

                $total += $quantity * $unitPrice;
            }

            $order->update(['total_amount' => $total]);

            $this->auditService->record(
                'order.created',
                ['order_id' => $order->id, 'order_number' => $order->order_number, 'total_amount' => $total],
                $actor
            );

            return $order->load('items');
        });
    }
}
