<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table("orders", function (Blueprint $table) {
            $table->foreignId("tv_channel_id")
                ->nullable()
                ->after("vendor_id")
                ->constrained("tv_channels")
                ->nullOnDelete();

            $table->foreignId("broadcast_schedule_id")
                ->nullable()
                ->after("tv_channel_id")
                ->constrained("broadcast_schedules")
                ->nullOnDelete();

            $table->index(["tv_channel_id", "broadcast_schedule_id"]);
        });
    }

    public function down(): void
    {
        Schema::table("orders", function (Blueprint $table) {
            $table->dropIndex(["tv_channel_id", "broadcast_schedule_id"]);
            $table->dropConstrainedForeignId("broadcast_schedule_id");
            $table->dropConstrainedForeignId("tv_channel_id");
        });
    }
};
