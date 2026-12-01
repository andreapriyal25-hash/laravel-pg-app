<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_category_and_product(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::create([
            'code' => 'VND-TEST-01',
            'name' => 'Vendor Test',
        ]);

        $this->actingAs($user)
            ->post(route('categories.store'), [
                'name' => 'Elektronik Test',
                'is_active' => 1,
            ])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Elektronik Test')->firstOrFail();

        $this->actingAs($user)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'vendor_id' => $vendor->id,
                'sku' => 'TEST-SKU-001',
                'name' => 'Produk Test',
                'price' => 100000,
                'stock' => 10,
                'is_active' => 1,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'TEST-SKU-001',
            'stock' => 10,
        ]);
    }

    public function test_order_decrements_stock_and_records_movement_and_rejects_excess_qty(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::create([
            'code' => 'VND-ORD-01',
            'name' => 'Vendor Order Test',
        ]);
        $product = Product::create([
            'vendor_id' => $vendor->id,
            'sku' => 'ORD-SKU-001',
            'name' => 'Barang Stok Terbatas',
            'price' => 250000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('orders.create'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'delta' => -2,
        ]);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'quantity' => 10,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);
    }

    public function test_cancel_order_restores_stock_and_records_positive_movement(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::create([
            'code' => 'VND-CNL-01',
            'name' => 'Vendor Cancel Test',
        ]);
        $product = Product::create([
            'vendor_id' => $vendor->id,
            'sku' => 'CNL-SKU-001',
            'name' => 'Barang Retur Stok',
            'price' => 150000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'product_id' => $product->id,
                'quantity' => 4,
            ])
            ->assertRedirect(route('orders.create'));

        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($user)
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.create'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'delta' => 4,
        ]);
    }
}
