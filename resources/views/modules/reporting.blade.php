@extends('layouts.app')

@section('title', 'Modul Reporting & Audit Log')
@section('page_title', 'Modul: REPORTING (EXCEL) & AUDIT LOG')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
@media (max-width: 1024px) {
.excel-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
.excel-kpi-grid { grid-template-columns: 1fr; }
}
.excel-kpi-card { border: 1px solid #cbd5e1; border-radius: 4px; padding: 12px 14px; background: #f8fafc; }
.excel-kpi-label { font-size: 12px; font-weight: 600; color: #475569; }
.excel-kpi-val { font-size: 19px; font-weight: 700; color: #0f172a; margin-top: 4px; font-variant-numeric: tabular-nums; text-align: right; }
.excel-export-grid { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #1e40af; background: #1d4ed8; color: #fff; }
.excel-btn:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.mono-col { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 12px; word-break: break-word; }
</style>

<div class="excel-panel">
<div class="excel-header">
<h1 class="excel-title">Modul: REPORTING (EXCEL) &amp; AUDIT LOG</h1>
</div>

<div class="excel-kpi-grid">
<div class="excel-kpi-card">
    <div class="excel-kpi-label">Pembayaran Paid</div>
    <div class="excel-kpi-val">Rp {{ number_format($totalPaid ?? 0, 0, ',', '.') }}</div>
</div>
<div class="excel-kpi-card">
    <div class="excel-kpi-label">Pembayaran Pending</div>
    <div class="excel-kpi-val">Rp {{ number_format($totalPendingPayments ?? 0, 0, ',', '.') }}</div>
</div>
<div class="excel-kpi-card">
    <div class="excel-kpi-label">Total Shipment</div>
    <div class="excel-kpi-val">{{ number_format((int) ($shipmentsCount ?? 0), 0, ',', '.') }}</div>
</div>
<div class="excel-kpi-card">
    <div class="excel-kpi-label">Mutasi Stok</div>
    <div class="excel-kpi-val">{{ number_format((int) ($movementsCount ?? 0), 0, ',', '.') }}</div>
</div>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
<h2 class="excel-title" style="font-size:16px;">Ekspor Laporan Excel (CSV UTF-8)</h2>
</div>

<form method="GET" action="{{ route('modules.report-excel.export') }}" class="excel-export-grid">
<div class="excel-field">
    <label for="exp_type">Jenis Laporan</label>
    <select id="exp_type" name="type" class="excel-input">
        <option value="orders">Rekap Order &amp; Biaya</option>
        <option value="sales">Rekap Sales Harian</option>
        <option value="stock">Stok Barang &amp; HPP</option>
        <option value="settlements">Settlement (Vendor / TV / Dev)</option>
    </select>
</div>
<div class="excel-field">
    <label for="exp_month">Filter Bulan (Opsional)</label>
    <input id="exp_month" type="month" name="month" class="excel-input" value="{{ now()->format('Y-m') }}">
</div>
<div class="excel-field">
    <button type="submit" class="excel-btn">Unduh CSV (Excel)</button>
</div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
<h2 class="excel-title" style="font-size:16px;">Riwayat Log Audit Terbaru</h2>
</div>

<div class="excel-table-wrap">
<table class="excel-table">
    <thead>
        <tr>
            <th style="width:70px;">ID</th>
            <th>User</th>
            <th>Action</th>
            <th>Payload</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recentLogs ?? [] as $log)
            <tr>
                <td>#{{ $log->id }}</td>
                <td>{{ $log->user?->name ?? ("User #" . ($log->user_id ?? "-")) }}</td>
                <td><strong>{{ $log->action }}</strong></td>
                <td class="mono-col"><code>{{ json_encode($log->payload) }}</code></td>
                <td style="white-space:nowrap;">{{ $log->created_at }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:14px;color:#64748b;">Belum ada log audit tercatat.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
</div>
@endsection
