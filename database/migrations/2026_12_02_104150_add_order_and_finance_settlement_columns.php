<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (Schema::hasTable("orders")) {
        Schema::table("orders", function (Blueprint $table) {
            if (! Schema::hasColumn("orders", "ordered_at")) {
                $table->timestamp("ordered_at")->nullable()->after("order_number");
            }
            if (! Schema::hasColumn("orders", "customer_name")) {
                $table->string("customer_name", 150)->nullable()->after("ordered_at");
            }
            if (! Schema::hasColumn("orders", "phone_primary")) {
                $table->string("phone_primary", 40)->nullable()->after("customer_name");
            }
            if (! Schema::hasColumn("orders", "phone_secondary")) {
                $table->string("phone_secondary", 40)->nullable()->after("phone_primary");
            }
            if (! Schema::hasColumn("orders", "customer_address")) {
                $table->text("customer_address")->nullable()->after("phone_secondary");
            }
            if (! Schema::hasColumn("orders", "destination")) {
                $table->string("destination", 150)->nullable()->after("customer_address");
            }
            if (! Schema::hasColumn("orders", "shipping_cost")) {
                $table->decimal("shipping_cost", 15, 2)->default(0)->after("total_amount");
            }
            if (! Schema::hasColumn("orders", "tv_fee")) {
                $table->decimal("tv_fee", 15, 2)->default(0)->after("shipping_cost");
            }
            if (! Schema::hasColumn("orders", "hpp_amount")) {
                $table->decimal("hpp_amount", 15, 2)->default(0)->after("tv_fee");
            }
            if (! Schema::hasColumn("orders", "payment_method")) {
                $table->string("payment_method", 50)->nullable()->after("hpp_amount");
            }
            if (! Schema::hasColumn("orders", "settlement_status")) {
                $table->string("settlement_status", 30)->default("booked")->after("payment_method");
            }
            if (! Schema::hasColumn("orders", "expedition")) {
                $table->string("expedition", 80)->nullable()->after("settlement_status");
            }
            if (! Schema::hasColumn("orders", "transfer_info")) {
                $table->string("transfer_info", 255)->nullable()->after("expedition");
            }
            if (! Schema::hasColumn("orders", "tracking_number")) {
                $table->string("tracking_number", 100)->nullable()->after("transfer_info");
            }
            if (! Schema::hasColumn("orders", "expired_at")) {
                $table->timestamp("expired_at")->nullable()->after("tracking_number");
            }
            if (! Schema::hasColumn("orders", "remark")) {
                $table->text("remark")->nullable()->after("expired_at");
            }
        });
    }

    if (! Schema::hasTable("finance_settlements")) {
        Schema::create("finance_settlements", function (Blueprint $table) {
            $table->id();
            $table->string("recipient_type", 30);
            $table->unsignedBigInteger("recipient_id")->nullable();
            $table->string("recipient_name", 150);
            $table->string("reference_number", 100)->nullable();
            $table->decimal("amount", 15, 2)->default(0);
            $table->string("status", 20)->default("issued");
            $table->timestamp("issued_at")->nullable();
            $table->timestamp("paid_at")->nullable();
            $table->text("notes")->nullable();
            $table->foreignId("created_by")->nullable()->constrained("users")->nullOnDelete();
            $table->timestamps();
            $table->index(["recipient_type", "status"]);
        });
    }
}

public function down(): void
{
    Schema::dropIfExists("finance_settlements");

    if (Schema::hasTable("orders")) {
        Schema::table("orders", function (Blueprint $table) {
            $cols = [
                "ordered_at", "customer_name", "phone_primary", "phone_secondary",
                "customer_address", "destination", "shipping_cost", "tv_fee",
                "hpp_amount", "payment_method", "settlement_status", "expedition",
                "transfer_info", "tracking_number", "expired_at", "remark",
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn("orders", $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
};