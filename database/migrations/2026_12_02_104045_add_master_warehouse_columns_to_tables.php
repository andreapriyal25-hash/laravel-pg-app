<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (Schema::hasTable("products")) {
        Schema::table("products", function (Blueprint $table) {
            if (! Schema::hasColumn("products", "unit")) {
                $table->string("unit", 30)->default("pcs")->after("name");
            }
            if (! Schema::hasColumn("products", "cost_price")) {
                $table->decimal("cost_price", 15, 2)->default(0)->after("price");
            }
            if (! Schema::hasColumn("products", "min_stock")) {
                $table->integer("min_stock")->default(0)->after("stock");
            }
            if (! Schema::hasColumn("products", "rack_location")) {
                $table->string("rack_location", 80)->nullable()->after("min_stock");
            }
            if (! Schema::hasColumn("products", "notes")) {
                $table->text("notes")->nullable()->after("is_active");
            }
        });
    }

    if (Schema::hasTable("stock_movements")) {
        Schema::table("stock_movements", function (Blueprint $table) {
            if (! Schema::hasColumn("stock_movements", "movement_type")) {
                $table->string("movement_type", 30)->default("adjustment")->after("product_id");
            }
            if (! Schema::hasColumn("stock_movements", "reference_code")) {
                $table->string("reference_code", 80)->nullable()->after("reason");
            }
            if (! Schema::hasColumn("stock_movements", "notes")) {
                $table->text("notes")->nullable()->after("reference_code");
            }
            if (! Schema::hasColumn("stock_movements", "user_id")) {
                $table->foreignId("user_id")->nullable()->constrained("users")->nullOnDelete()->after("id");
            }
        });
    }
}

public function down(): void
{
    if (Schema::hasTable("products")) {
        Schema::table("products", function (Blueprint $table) {
            foreach (["unit", "cost_price", "min_stock", "rack_location", "notes"] as $col) {
                if (Schema::hasColumn("products", $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    if (Schema::hasTable("stock_movements")) {
        Schema::table("stock_movements", function (Blueprint $table) {
            if (Schema::hasColumn("stock_movements", "user_id")) {
                $table->dropConstrainedForeignId("user_id");
            }
            foreach (["movement_type", "reference_code", "notes"] as $col) {
                if (Schema::hasColumn("stock_movements", $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
};