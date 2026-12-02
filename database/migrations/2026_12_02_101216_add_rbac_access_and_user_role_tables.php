<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (! Schema::hasTable("user_role")) {
        Schema::create("user_role", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained("users")->cascadeOnDelete();
            $table->foreignId("role_id")->constrained("roles")->cascadeOnDelete();
            $table->timestamps();
            $table->unique(["user_id", "role_id"]);
        });
    }

    if (! Schema::hasTable("role_permissions")) {
        Schema::create("role_permissions", function (Blueprint $table) {
            $table->id();
            $table->foreignId("role_id")->constrained("roles")->cascadeOnDelete();
            $table->string("module_key", 60);
            $table->boolean("can_view")->default(false);
            $table->boolean("can_create")->default(false);
            $table->boolean("can_update")->default(false);
            $table->boolean("can_delete")->default(false);
            $table->boolean("can_export")->default(false);
            $table->timestamps();
            $table->unique(["role_id", "module_key"]);
        });
    }

    $defaultRoles = [
        ["name" => "admin", "description" => "Administrator penuh seluruh modul dan pengaturan sistem"],
        ["name" => "marketing", "description" => "Pengelola campaign, jadwal siaran TV, dan pemantauan performa"],
        ["name" => "sales", "description" => "Pengelola order, kalender penjualan, dan tren transaksi"],
        ["name" => "warehouse", "description" => "Pengelola stok barang, stock opname, dan pergerakan stok"],
        ["name" => "finance", "description" => "Pengelola settlement pembayaran, vendor, channel TV, dan pengembang"],
        ["name" => "tv", "description" => "Pemantau channel TV, CTR promo, dan jadwal tayang"],
    ];

    foreach ($defaultRoles as $r) {
        DB::table("roles")->updateOrInsert(
            ["name" => $r["name"]],
            ["description" => $r["description"], "updated_at" => now(), "created_at" => now()]
        );
    }

    $adminRoleId = DB::table("roles")->where("name", "admin")->value("id");
    if ($adminRoleId) {
        $modules = [
            "dashboard", "master_data", "schedule", "order",
            "sales", "warehouse", "finance", "report_excel", "administration",
        ];
        foreach ($modules as $mod) {
            DB::table("role_permissions")->updateOrInsert(
                ["role_id" => $adminRoleId, "module_key" => $mod],
                [
                    "can_view" => true,
                    "can_create" => true,
                    "can_update" => true,
                    "can_delete" => true,
                    "can_export" => true,
                    "updated_at" => now(),
                    "created_at" => now(),
                ]
            );
        }

        $adminUsers = DB::table("users")->where("role", "admin")->pluck("id");
        foreach ($adminUsers as $uid) {
            DB::table("user_role")->updateOrInsert(
                ["user_id" => $uid, "role_id" => $adminRoleId],
                ["updated_at" => now(), "created_at" => now()]
            );
        }
    }
}

public function down(): void
{
    Schema::dropIfExists("role_permissions");
    Schema::dropIfExists("user_role");
}
};