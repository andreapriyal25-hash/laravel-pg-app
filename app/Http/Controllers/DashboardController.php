<?php

namespace App\Http\Controllers;

use App\Models\BroadcastSchedule;
use App\Models\FinanceSettlement;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\TvChannel;
use Illuminate\View\View;

class DashboardController extends Controller
{
public function __invoke(): View
{
    $totalImpressions = (int) BroadcastSchedule::sum("impressions");
    $totalClicks = (int) BroadcastSchedule::sum("clicks");
    $overallCtr = $totalImpressions > 0
        ? round(($totalClicks / $totalImpressions) * 100, 2)
        : 0.0;

    $totalOrders = Order::count();
    $bookedOrders = Order::where("status", "booked")->count();
    $paidOrders = Order::where("status", "paid")->count();
    $cancelledOrders = Order::where("status", "cancelled")->count();
    $paidRevenue = (float) Order::where("status", "paid")->sum("total_amount");
    $bookedRevenue = (float) Order::where("status", "booked")->sum("total_amount");

    $issuedSettlementTotal = (float) FinanceSettlement::where("status", "issued")->sum("amount");
    $paidSettlementTotal = (float) FinanceSettlement::where("status", "paid")->sum("amount");
    $stockMovementsCount = StockMovement::count();

    $channelPerformance = TvChannel::query()
        ->withCount("schedules")
        ->withSum("schedules", "impressions")
        ->withSum("schedules", "clicks")
        ->withCount([
            "orders as paid_orders_count" => fn ($q) => $q->where("status", "paid"),
            "orders as booked_orders_count" => fn ($q) => $q->where("status", "booked"),
        ])
        ->withSum([
            "orders as paid_revenue" => fn ($q) => $q->where("status", "paid"),
        ], "total_amount")
        ->orderBy("code")
        ->get();

    $activeProductsCount = Product::where("is_active", true)->count();

    return view("dashboard", compact(
        "totalImpressions",
        "totalClicks",
        "overallCtr",
        "totalOrders",
        "bookedOrders",
        "paidOrders",
        "cancelledOrders",
        "paidRevenue",
        "bookedRevenue",
        "issuedSettlementTotal",
        "paidSettlementTotal",
        "stockMovementsCount",
        "channelPerformance",
        "activeProductsCount"
    ));
}
}
