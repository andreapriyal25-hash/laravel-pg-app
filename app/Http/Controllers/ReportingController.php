<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FinanceSettlement;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

public function export(Request $request): StreamedResponse
{
    $type = (string) $request->input("type", "orders");
    if (! in_array($type, ["sales", "orders", "stock", "settlements"], true)) {
        $type = "orders";
    }

    $monthParam = trim((string) $request->input("month", ""));
    $monthStart = null;
    $monthEnd = null;
    if ($monthParam !== "") {
        try {
            $monthStart = Carbon::createFromFormat("Y-m", $monthParam)->startOfMonth();
            $monthEnd = (clone $monthStart)->endOfMonth();
        } catch (\Throwable) {
            $monthStart = null;
            $monthEnd = null;
        }
    }

    $suffix = $monthStart ? ("_" . $monthStart->format("Y-m")) : "";
    $filename = "report_" . $type . $suffix . "_" . now()->format("Ymd_His") . ".csv";

    AuditLog::create([
        "user_id" => auth()->id(),
        "action" => "reporting.excel.exported",
        "payload" => [
            "type" => $type,
            "month" => $monthParam !== "" ? $monthParam : null,
            "filename" => $filename,
        ],
    ]);

    return response()->streamDownload(function () use ($type, $monthStart, $monthEnd) {
        $out = fopen("php://output", "w");
        fwrite($out, "\xEF\xBB\xBF");

        if ($type === "sales") {
            fputcsv($out, ["Tanggal", "Order Count", "Paid Count", "Booked Count", "Total Revenue", "Paid Revenue"]);

            $query = Order::query()
                ->where("status", "!=", "cancelled");

            if ($monthStart && $monthEnd) {
                $query->whereRaw("COALESCE(ordered_at, created_at) BETWEEN ? AND ?", [
                    $monthStart->copy()->startOfDay()->toDateTimeString(),
                    $monthEnd->copy()->endOfDay()->toDateTimeString(),
                ]);
            }

            $rowsByDate = [];
            foreach ($query->orderByRaw("COALESCE(ordered_at, created_at) asc")->get() as $ord) {
                $dt = $ord->ordered_at ? Carbon::parse($ord->ordered_at) : Carbon::parse($ord->created_at);
                $dayKey = $dt->format("Y-m-d");
                if (! isset($rowsByDate[$dayKey])) {
                    $rowsByDate[$dayKey] = [
                        "date" => $dayKey,
                        "order_count" => 0,
                        "paid_count" => 0,
                        "booked_count" => 0,
                        "total_revenue" => 0.0,
                        "paid_revenue" => 0.0,
                    ];
                }
                $amt = (float) $ord->total_amount;
                $isPaid = strtolower((string) ($ord->settlement_status ?: $ord->status)) === "paid";

                $rowsByDate[$dayKey]["order_count"]++;
                $rowsByDate[$dayKey]["total_revenue"] += $amt;
                if ($isPaid) {
                    $rowsByDate[$dayKey]["paid_count"]++;
                    $rowsByDate[$dayKey]["paid_revenue"] += $amt;
                } else {
                    $rowsByDate[$dayKey]["booked_count"]++;
                }
            }

            foreach ($rowsByDate as $r) {
                fputcsv($out, [
                    $r["date"],
                    $r["order_count"],
                    $r["paid_count"],
                    $r["booked_count"],
                    number_format($r["total_revenue"], 2, ".", ""),
                    number_format($r["paid_revenue"], 2, ".", ""),
                ]);
            }
        } elseif ($type === "stock") {
            fputcsv($out, ["SKU", "Nama Barang", "Satuan", "Lokasi Rak", "Min Stok", "Stok Saat Ini", "HPP", "Harga Jual", "Aktif"]);

            foreach (Product::query()->orderBy("name")->get() as $prod) {
                fputcsv($out, [
                    $prod->sku ?? "",
                    $prod->name,
                    $prod->unit ?? "pcs",
                    $prod->rack_location ?? "",
                    (int) ($prod->min_stock ?? 0),
                    (int) $prod->stock,
                    number_format((float) ($prod->cost_price ?? 0), 2, ".", ""),
                    number_format((float) $prod->price, 2, ".", ""),
                    $prod->is_active ? "yes" : "no",
                ]);
            }
        } elseif ($type === "settlements") {
            fputcsv($out, ["ID", "Tipe Penerima", "Nama Penerima", "No Referensi", "Nominal", "Status", "Issued At", "Paid At", "Catatan"]);

            $q = FinanceSettlement::query()->latest("id");
            if ($monthStart && $monthEnd) {
                $q->whereBetween("created_at", [
                    $monthStart->copy()->startOfDay()->toDateTimeString(),
                    $monthEnd->copy()->endOfDay()->toDateTimeString(),
                ]);
            }

            foreach ($q->get() as $stl) {
                fputcsv($out, [
                    $stl->id,
                    $stl->recipient_type,
                    $stl->recipient_name,
                    $stl->reference_number ?? "",
                    number_format((float) $stl->amount, 2, ".", ""),
                    $stl->status,
                    (string) ($stl->issued_at ?? ""),
                    (string) ($stl->paid_at ?? ""),
                    $stl->notes ?? "",
                ]);
            }
        } else {
            fputcsv($out, [
                "No Order", "Tanggal Order", "Customer", "Telp Utama", "Tujuan",
                "Channel TV", "Status", "Settlement", "Ongkir", "Biaya TV", "HPP", "Total", "Ekspedisi", "No Resi", "Remark",
            ]);

            $q = Order::query()->with("tvChannel")->orderByDesc("id");
            if ($monthStart && $monthEnd) {
                $q->whereRaw("COALESCE(ordered_at, created_at) BETWEEN ? AND ?", [
                    $monthStart->copy()->startOfDay()->toDateTimeString(),
                    $monthEnd->copy()->endOfDay()->toDateTimeString(),
                ]);
            }

            foreach ($q->get() as $ord) {
                fputcsv($out, [
                    $ord->order_number,
                    (string) ($ord->ordered_at ?? $ord->created_at),
                    $ord->customer_name ?? "",
                    $ord->phone_primary ?? "",
                    $ord->destination ?? "",
                    $ord->tvChannel?->code ?? "",
                    $ord->status,
                    $ord->settlement_status ?? "",
                    number_format((float) ($ord->shipping_cost ?? 0), 2, ".", ""),
                    number_format((float) ($ord->tv_fee ?? 0), 2, ".", ""),
                    number_format((float) ($ord->hpp_amount ?? 0), 2, ".", ""),
                    number_format((float) $ord->total_amount, 2, ".", ""),
                    $ord->expedition ?? "",
                    $ord->tracking_number ?? "",
                    $ord->remark ?? "",
                ]);
            }
        }

        fclose($out);
    }, $filename, [
        "Content-Type" => "text/csv; charset=UTF-8",
    ]);
}
}
