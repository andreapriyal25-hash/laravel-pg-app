<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\StockMovement;
use Illuminate\View\View;

class ReportingController extends Controller
{
    public function index(): View
    {
        $orderCounts = Order::query()
            ->selectRaw("status, count(*) as total")
            ->groupBy("status")
            ->pluck("total", "status");

        $totalPaid = (float) Payment::where("status", "paid")->sum("amount");
        $totalPendingPayments = (float) Payment::where("status", "pending")->sum("amount");
        $shipmentsCount = Shipment::count();
        $movementsCount = StockMovement::count();

        $recentLogs = AuditLog::query()
            ->with("user")
            ->latest()
            ->limit(25)
            ->get();

        return view("modules.reporting", compact(
            "orderCounts",
            "totalPaid",
            "totalPendingPayments",
            "shipmentsCount",
            "movementsCount",
            "recentLogs"
        ));
    }
}
