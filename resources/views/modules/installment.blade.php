@extends('layouts.app')

@section('title', 'Modul Installment & Pembayaran')
@section('page_title', 'Modul: INSTALLMENT & PEMBAYARAN')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-kpi-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
.excel-kpi-card { border: 1px solid #cbd5e1; border-radius: 4px; padding: 12px 14px; background: #f8fafc; }
.excel-kpi-label { font-size: 12px; font-weight: 600; color: #475569; }
.excel-kpi-val { font-size: 19px; font-weight: 700; color: #0f172a; margin-top: 4px; font-variant-numeric: tabular-nums; }
.excel-pay-grid { display: grid; grid-template-columns: 2.1fr 1.2fr 1.2fr 1fr auto; gap: 10px; align-items: end; }
@media (max-width: 1024px) {
    .excel-pay-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-kpi-grid, .excel-pay-grid { grid-template-columns: 1fr; }
}
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.status-paid { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.status-pending { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
.status-failed { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Modul: INSTALLMENT &amp; PEMBAYARAN</h1>
</div>

@if(session('status'))
    <div class="excel-alert-ok">{{ session('status') }}</div>
@endif

@if($errors->any())
    <div class="excel-alert-err">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="excel-kpi-grid">
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Total Pembayaran Terverifikasi (Paid)</div>
        <div class="excel-kpi-val">Rp {{ number_format($totalCollected ?? 0, 0, ',', '.') }}</div>
    </div>
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Order Status Booked</div>
        <div class="excel-kpi-val">{{ $pendingOrdersCount ?? 0 }} Order</div>
    </div>
</div>

<div class="excel-section-label">Catat Pembayaran / Cicilan Baru</div>
<form method="POST" action="{{ route('modules.installment.store') }}" class="excel-pay-grid">
    @csrf
    <div class="excel-field">
        <label for="pmt_order_id">Order Aktif</label>
        <select id="pmt_order_id" name="order_id" class="excel-input" required>
            @foreach($orders ?? [] as $ord)
                <option value="{{ $ord->id }}">
                    #{{ $ord->id }} ({{ strtoupper($ord->status) }}) - Total Rp {{ number_format((float) $ord->total_amount, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="pmt_method">Metode Pembayaran</label>
        <input id="pmt_method" type="text" name="method" class="excel-input" value="{{ old('method', 'transfer_bank') }}" required>
    </div>
    <div class="excel-field">
        <label for="pmt_amount">Nominal (Rp)</label>
        <input id="pmt_amount" type="number" name="amount" class="excel-input num-col" step="0.01" min="0.01" value="{{ old('amount') }}" required>
    </div>
    <div class="excel-field">
        <label for="pmt_status">Status Pembayaran</label>
        <select id="pmt_status" name="status" class="excel-input" required>
            <option value="paid" @selected(old('status', 'paid') === 'paid')>paid</option>
            <option value="pending" @selected(old('status') === 'pending')>pending</option>
            <option value="failed" @selected(old('status') === 'failed')>failed</option>
        </select>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Pembayaran</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Riwayat Pembayaran &amp; Cicilan</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Order</th>
                <th>Channel TV</th>
                <th>Metode</th>
                <th class="num-col">Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments ?? [] as $pmt)
                @php $st = strtolower((string) $pmt->status); @endphp
                <tr>
                    <td>#{{ $pmt->id }}</td>
                    <td>Order #{{ $pmt->order_id }}</td>
                    <td>{{ $pmt->order?->tvChannel?->code ?? "-" }}</td>
                    <td>{{ $pmt->method }}</td>
                    <td class="num-col">Rp {{ number_format((float) $pmt->amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-pill {{ $st === 'paid' ? 'status-paid' : ($st === 'failed' ? 'status-failed' : 'status-pending') }}">
                            {{ $pmt->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:14px;color:#64748b;">Belum ada data pembayaran tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
