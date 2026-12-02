<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\TvChannel;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

    $vendors = Vendor::query()
        ->orderBy("name")
        ->get();

    $channels = TvChannel::query()
        ->orderBy("code")
        ->get();

    $activeProductsCount = Product::where("is_active", true)->count();
    $totalStockUnits = (int) Product::sum("stock");

    return view("modules.catalog", compact(
        "products",
        "categories",
        "vendors",
        "channels",
        "activeProductsCount",
        "totalStockUnits"
    ));
}

public function store(Request $request): RedirectResponse
{
    $entity = (string) $request->input("entity", "product");

    if ($entity === "category") {
        $validated = $request->validate([
            "name" => ["required", "string", "max:120"],
            "slug" => ["nullable", "string", "max:140"],
        ]);

        DB::transaction(function () use ($validated) {
            $slug = trim((string) ($validated["slug"] ?? ""));
            if ($slug === "") {
                $slug = Str::slug($validated["name"]);
            }
            $cat = Category::create([
                "name" => $validated["name"],
                "slug" => $slug,
            ]);
            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "master_data.category.created",
                "payload" => ["category_id" => $cat->id, "name" => $cat->name],
            ]);
        });

        return redirect()->route("modules.master-data.index")->with("status", "Kategori berhasil ditambahkan.");
    }

    if ($entity === "vendor") {
        $validated = $request->validate([
            "name" => ["required", "string", "max:150"],
            "contact_name" => ["nullable", "string", "max:120"],
            "phone" => ["nullable", "string", "max:40"],
            "address" => ["nullable", "string", "max:500"],
        ]);

        DB::transaction(function () use ($validated) {
            $vendor = Vendor::create([
                "name" => $validated["name"],
                "contact_name" => $validated["contact_name"] ?? null,
                "phone" => $validated["phone"] ?? null,
                "address" => $validated["address"] ?? null,
            ]);
            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "master_data.vendor.created",
                "payload" => ["vendor_id" => $vendor->id, "name" => $vendor->name],
            ]);
        });

        return redirect()->route("modules.master-data.index")->with("status", "Vendor berhasil ditambahkan.");
    }

    if ($entity === "tv_channel") {
        $validated = $request->validate([
            "code" => ["required", "string", "max:30"],
            "name" => ["required", "string", "max:120"],
            "is_active" => ["nullable", "boolean"],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $ch = TvChannel::create([
                "code" => strtoupper(trim($validated["code"])),
                "name" => $validated["name"],
                "is_active" => $request->has("is_active") ? (bool) $request->boolean("is_active") : true,
            ]);
            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "master_data.tv_channel.created",
                "payload" => ["tv_channel_id" => $ch->id, "code" => $ch->code, "name" => $ch->name],
            ]);
        });

        return redirect()->route("modules.master-data.index")->with("status", "Channel TV berhasil ditambahkan.");
    }

    $validated = $request->validate([
        "category_id" => ["nullable", "integer", "exists:categories,id"],
        "vendor_id" => ["nullable", "integer", "exists:vendors,id"],
        "sku" => ["required", "string", "max:64", "unique:products,sku"],
        "name" => ["required", "string", "max:180"],
        "unit" => ["nullable", "string", "max:30"],
        "description" => ["nullable", "string"],
        "price" => ["required", "numeric", "min:0"],
        "cost_price" => ["nullable", "numeric", "min:0"],
        "stock" => ["required", "integer", "min:0"],
        "min_stock" => ["nullable", "integer", "min:0"],
        "rack_location" => ["nullable", "string", "max:80"],
        "notes" => ["nullable", "string"],
        "is_active" => ["nullable", "boolean"],
    ]);

    DB::transaction(function () use ($validated, $request) {
        $product = Product::create([
            "category_id" => $validated["category_id"] ?? null,
            "vendor_id" => $validated["vendor_id"] ?? null,
            "sku" => $validated["sku"],
            "name" => $validated["name"],
            "unit" => $validated["unit"] ?: "pcs",
            "description" => $validated["description"] ?? null,
            "price" => $validated["price"],
            "cost_price" => $validated["cost_price"] ?? 0,
            "stock" => (int) $validated["stock"],
            "min_stock" => (int) ($validated["min_stock"] ?? 0),
            "rack_location" => $validated["rack_location"] ?? null,
            "notes" => $validated["notes"] ?? null,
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
                "cost_price" => (float) $product->cost_price,
                "stock" => (int) $product->stock,
            ],
        ]);
    });

    return redirect()
        ->route("modules.master-data.index")
        ->with("status", "Produk katalog berhasil ditambahkan.");
}
}
