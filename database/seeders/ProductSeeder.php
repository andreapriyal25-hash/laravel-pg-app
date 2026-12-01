<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $defaultCategory = Category::orderBy('id')->first();

        if ($defaultCategory) {
            Product::whereNull('category_id')->update([
                'category_id' => $defaultCategory->id,
            ]);
        }

        $vendor = Vendor::find(2) ?? Vendor::first();
        $kitchenCategory = Category::where('slug', 'dapur')->first() ?? $defaultCategory;

        if ($vendor && $kitchenCategory) {
            Product::firstOrCreate(
                ['sku' => 'NET-DPR-001'],
                [
                    'category_id' => $kitchenCategory->id,
                    'vendor_id' => $vendor->id,
                    'name' => 'Air Fryer Digital 5.5L',
                    'description' => 'Produk katalog awal Modul 2.',
                    'price' => 750000.00,
                    'stock' => 25,
                    'is_active' => true,
                ]
            );
        }
    }
}
