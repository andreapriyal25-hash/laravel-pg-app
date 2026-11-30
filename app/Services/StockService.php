<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    public function adjust(Product $product, int $delta, string $reason = ''): StockMovement
    {
        return DB::transaction(function () use ($product, $delta, $reason) {
            $locked = Product::query()->lockForUpdate()->findOrFail($product->id);
            $nextStock = $locked->stock + $delta;

            if ($nextStock < 0) {
                throw new RuntimeException("Stok produk [{$locked->sku}] tidak mencukupi.");
            }

            $locked->update(['stock' => $nextStock]);
            $product->refresh();

            return StockMovement::create([
                'product_id' => $locked->id,
                'delta' => $delta,
                'reason' => $reason,
            ]);
        });
    }
}
