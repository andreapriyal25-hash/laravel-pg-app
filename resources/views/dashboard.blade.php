@extends('layouts.app')

@section('title', 'Dashboard Ringkasan TV Commerce & Order')
@section('page_title', 'Dashboard Ringkasan TV Commerce & Order')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
@media (max-width: 1100px) {
    .excel-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-kpi-grid { grid-template-columns: 1fr; }
}
.excel-kpi-card { border: 1px solid #cbd5e1; border-radius: 4px; padding: 12px 14px; background: #f8fafc; }
.excel-kpi-label { font-size: 12px; font-weight: 600; color: #475569; }
.excel-kpi-val { font-size: 20px; font-weight: 700; color: #0f172a; margin-top: 4px; font-variant-numeric: tabular-nums; text-align: right; }
.excel-kpi-sub { font-size: 12px; color: #64748b; margin-top: 6px; font-variant-numeric: tabular-nums; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table th.num-col, .excel-table td.num-col { text-align: right; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Dashboard Ringkasan TV Commerce &amp; Order</h1>
</div>

<div class="excel-kpi-grid">
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">CTR Siaran Keseluruhan</div>
        <div class="excel-kpi-val">{{ number_format($overallCtr ?? 0, 2) }}%</div>
        <div class="excel-kpi-sub">{{ number_format($totalClicks ?? 0) }} klik / {{ number_format($totalImpressions ?? 0) }} impresi</div>
    </div>

    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Order Paid / Booked</div>
        <div class="excel-kpi-val">{{ number_format((int) ($paidOrders ?? 0), 0, ',', '.') }} Paid / {{ number_format((int) ($bookedOrders ?? 0), 0, ',', '.') }} Booked</div>
        <div class="excel-kpi-sub">Total {{ number_format((int) ($totalOrders ?? 0), 0, ',', '.') }} order ({{ number_format((int) ($cancelledOrders ?? 0), 0, ',', '.') }} cancelled)</div>
    </div>

    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Omzet Paid</div>
        <div class="excel-kpi-val">Rp {{ number_format((float) ($paidRevenue ?? 0), 0, ',', '.') }}</div>
        <div class="excel-kpi-sub">Pipeline Booked: Rp {{ number_format((float) ($bookedRevenue ?? 0), 0, ',', '.') }}</div>
    </div>

    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Katalog Produk Aktif</div>
        <div class="excel-kpi-val">{{ number_format((int) ($activeProductsCount ?? 0), 0, ',', '.') }} SKU</div>
        <div class="excel-kpi-sub">Siap diatribusikan ke slot TV</div>
    </div>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Performa per Channel TV</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th>Channel</th>
                <th class="num-col">Slot Tayang</th>
                <th class="num-col">Impresi</th>
                <th class="num-col">Klik</th>
                <th class="num-col">CTR (%)</th>
                <th class="num-col">Order Booked</th>
                <th class="num-col">Order Paid</th>
                <th class="num-col">Omzet Paid</th>
            </tr>
        </thead>
        <tbody>
            @forelse($channelPerformance ?? [] as $row)
                @php
                    $imp = (int) ($row->schedules_sum_impressions ?? 0);
                    $clk = (int) ($row->schedules_sum_clicks ?? 0);
                    $ctr = $imp > 0 ? round(($clk / $imp) * 100, 2) : 0.0;
                @endphp
                <tr>
                    <td><strong>{{ $row->code }}</strong> - {{ $row->name }}</td>
                    <td class="num-col">{{ number_format((int) ($row->schedules_count ?? 0), 0, ',', '.') }}</td>
                    <td class="num-col">{{ number_format($imp) }}</td>
                    <td class="num-col">{{ number_format($clk) }}</td>
                    <td class="num-col"><strong>{{ number_format($ctr, 2) }}%</strong></td>
                    <td class="num-col">{{ number_format((int) ($row->booked_orders_count ?? 0), 0, ',', '.') }}</td>
                    <td class="num-col">{{ number_format((int) ($row->paid_orders_count ?? 0), 0, ',', '.') }}</td>
                    <td class="num-col">Rp {{ number_format((float) ($row->paid_revenue ?? 0), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:14px;color:#64748b;">Belum ada data performa Channel TV.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection

<div class="excel-panel" style="margin-top:16px;">
  <div class="excel-header"><h2 class="excel-title" style="font-size:16px;">Ringkasan Settlement &amp; Mutasi Stok</h2></div>
  <div class="excel-kpi-grid">
    <div class="excel-kpi-card"><div class="excel-kpi-label">Settlement Issued</div><div class="excel-kpi-val">Rp {{ number_format((float) ($issuedSettlementTotal ?? 0), 0, ',', '.') }}</div></div>
    <div class="excel-kpi-card"><div class="excel-kpi-label">Settlement Paid</div><div class="excel-kpi-val">Rp {{ number_format((float) ($paidSettlementTotal ?? 0), 0, ',', '.') }}</div></div>
    <div class="excel-kpi-card"><div class="excel-kpi-label">Mutasi Stok</div><div class="excel-kpi-val">{{ number_format((int) ($stockMovementsCount ?? 0), 0, ',', '.') }}</div></div>
  </div>
</div>
