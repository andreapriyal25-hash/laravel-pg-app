<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("broadcast_schedules", function (Blueprint $table) {
            $table->id();
            $table->foreignId("tv_channel_id")->constrained("tv_channels")->cascadeOnDelete();
            $table->foreignId("product_id")->nullable()->constrained("products")->nullOnDelete();
            $table->string("program_title", 150)->nullable();
            $table->date("broadcast_date");
            $table->time("start_time");
            $table->time("end_time");
            $table->unsignedBigInteger("impressions")->default(0);
            $table->unsignedBigInteger("clicks")->default(0);
            $table->text("rundown_notes")->nullable();
            $table->timestamps();

            $table->index(["tv_channel_id", "broadcast_date", "start_time"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("broadcast_schedules");
    }
};
