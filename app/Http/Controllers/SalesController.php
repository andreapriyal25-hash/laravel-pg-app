<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesController extends Controller
{
public function index(Request $request): View
{
    $monthParam = (string) $request->input('month', now()->format('Y-m'));
    try {
        $monthStart = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
    } catch (\Throwable) {
        $monthStart = now()->startOfMonth();
    }
    $monthEnd = (clone $monthStart)->endOfMonth();

    $ordersInMonth = Order::query()
        ->with(['tvChannel', 'vendor'])
        ->where('status', '!=', 'cancelled')
        ->whereRaw('COALESCE(ordered_at, created_at) BETWEEN ? AND ?', [
            $monthStart->copy()->startOfDay()->toDateTimeString(),
            $monthEnd->copy()->endOfDay()->toDateTimeString(),
        ])
        ->get();

    $dailyMap = [];
    $cursor = $monthStart->copy();
    while ($cursor->lte($monthEnd)) {
        $key = $cursor->format('Y-m-d');
        $dailyMap[$key] = [
            'date' => $key,
            'day' => (int) $cursor->format('j'),
            'weekday' => (int) $cursor->dayOfWeek,
            'order_count' => 0,
            'paid_count' => 0,
            'booked_count' => 0,
            'total_revenue' => 0.0,
            'paid_revenue' => 0.0,
        ];
        $cursor->addDay();
    }

    foreach ($ordersInMonth as $ord) {
        $dt = $ord->ordered_at ? Carbon::parse($ord->ordered_at) : Carbon::parse($ord->created_at);
        $key = $dt->format('Y-m-d');
        if (! isset($dailyMap[$key])) {
            continue;
        }
        $amount = (float) $ord->total_amount;
        $isPaid = strtolower((string) ($ord->settlement_status ?: $ord->status)) === 'paid';

        $dailyMap[$key]['order_count']++;
        $dailyMap[$key]['total_revenue'] += $amount;
        if ($isPaid) {
            $dailyMap[$key]['paid_count']++;
            $dailyMap[$key]['paid_revenue'] += $amount;
        } else {
            $dailyMap[$key]['booked_count']++;
        }
    }

    $dailySeries = array_values($dailyMap);
    $maxDailyRevenue = max(array_merge([1.0], array_column($dailySeries, 'total_revenue')));

    $monthTotalRevenue = array_sum(array_column($dailySeries, 'total_revenue'));
    $monthPaidRevenue = array_sum(array_column($dailySeries, 'paid_revenue'));
    $monthOrderCount = array_sum(array_column($dailySeries, 'order_count'));

    $leadingBlanks = $monthStart->dayOfWeek;
    $calendarWeeks = [];
    $week = array_fill(0, $leadingBlanks, null);
    foreach ($dailySeries as $dayCell) {
        $week[] = $dayCell;
        if (count($week) === 7) {
            $calendarWeeks[] = $week;
            $week = [];
        }
    }
    if (! empty($week)) {
        while (count($week) < 7) {
            $week[] = null;
        }
        $calendarWeeks[] = $week;
    }

    return view('modules.sales', compact(
        'monthStart',
        'calendarWeeks',
        'dailySeries',
        'maxDailyRevenue',
        'monthTotalRevenue',
        'monthPaidRevenue',
        'monthOrderCount'
    ));
}
}
