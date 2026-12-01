<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(["category", "vendor"])
            ->latest()
            ->paginate(20);

        $categories = Category::query()
            ->orderBy("name")
            ->get();

        $activeProductsCount = Product::where("is_active", true)->count();
        $totalStockUnits = (int) Product::sum("stock");

        return view("modules.catalog", compact(
            "products",
            "categories",
            "activeProductsCount",
            "totalStockUnits"
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "category_id" => ["nullable", "integer", "exists:categories,id"],
            "sku" => ["required", "string", "max:64", "unique:products,sku"],
            "name" => ["required", "string", "max:180"],
            "description" => ["nullable", "string"],
            "price" => ["required", "numeric", "min:0"],
            "stock" => ["required", "integer", "min:0"],
            "is_active" => ["nullable", "boolean"],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $product = Product::create([
                "category_id" => $validated["category_id"] ?? null,
                "sku" => $validated["sku"],
                "name" => $validated["name"],
                "description" => $validated["description"] ?? null,
                "price" => $validated["price"],
                "stock" => (int) $validated["stock"],
                "is_active" => $request->has("is_active") ? (bool) $request->boolean("is_active") : true,
            ]);

            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "catalog.product_created",
                "payload" => [
                    "product_id" => $product->id,
                    "sku" => $product->sku,
                    "name" => $product->name,
                    "price" => (float) $product->price,
                    "stock" => (int) $product->stock,
                ],
            ]);
        });

        return redirect()
            ->route("modules.catalog.index")
            ->with("status", "Produk katalog berhasil ditambahkan.");
    }
}
