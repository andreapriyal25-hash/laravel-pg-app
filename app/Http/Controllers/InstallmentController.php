<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::query()
            ->with("order.tvChannel")
            ->latest()
            ->paginate(20);

        $orders = Order::query()
            ->with("tvChannel")
            ->withSum("payments", "amount")
            ->where("status", "!=", "cancelled")
            ->latest()
            ->get();

        $totalCollected = (float) Payment::where("status", "paid")->sum("amount");
        $pendingOrdersCount = Order::where("status", "booked")->count();

        return view("modules.installment", compact(
            "payments",
            "orders",
            "totalCollected",
            "pendingOrdersCount"
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            "order_id" => ["required", "integer", "exists:orders,id"],
            "method" => ["required", "string", "max:50"],
            "amount" => ["required", "numeric", "min:0.01"],
            "status" => ["required", "in:pending,paid,failed"],
        ]);

        DB::transaction(function () use ($validated) {
            $payment = Payment::create($validated);

            $order = Order::withSum("payments", "amount")->findOrFail($validated["order_id"]);
            $paidSum = (float) Payment::where("order_id", $order->id)
                ->where("status", "paid")
                ->sum("amount");

            if ($paidSum >= (float) $order->total_amount && $order->status !== "cancelled") {
                $order->update(["status" => "paid"]);
            }

            AuditLog::create([
                "user_id" => auth()->id(),
                "action" => "installment.payment_recorded",
                "payload" => [
                    "payment_id" => $payment->id,
                    "order_id" => $order->id,
                    "amount" => (float) $validated["amount"],
                    "status" => $validated["status"],
                ],
            ]);
        });

        return redirect()
            ->route("modules.installment.index")
            ->with("status", "Pembayaran / cicilan berhasil dicatat.");
    }
}
