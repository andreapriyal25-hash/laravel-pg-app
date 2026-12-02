@extends('layouts.app')

@section('title', 'Modul Fulfillment & Pengiriman')
@section('page_title', 'Modul: FULFILLMENT & PENGIRIMAN')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-ship-grid { display: grid; grid-template-columns: 1.5fr 1.3fr 1.1fr 1.5fr 0.7fr auto; gap: 10px; align-items: end; }
@media (max-width: 1100px) {
    .excel-ship-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-ship-grid { grid-template-columns: 1fr; }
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
.status-delivered, .status-shipped { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.status-packed { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
.status-returned { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Modul: FULFILLMENT &amp; PENGIRIMAN</h1>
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

<div class="excel-section-label">Catat Pengiriman &amp; Mutasi Stok</div>
<form method="POST" action="{{ route('modules.fulfillment.store') }}" class="excel-ship-grid">
    @csrf
    <div class="excel-field">
        <label for="shp_order_id">Order Aktif</label>
        <select id="shp_order_id" name="order_id" class="excel-input" required>
            @foreach($orders ?? [] as $ord)
                <option value="{{ $ord->id }}" @selected((string) old('order_id') === (string) $ord->id)>
                    Order #{{ $ord->id }} ({{ strtoupper($ord->status) }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="shp_tracking">No. Resi (Tracking)</label>
        <input id="shp_tracking" type="text" name="tracking_number" class="excel-input" value="{{ old('tracking_number') }}" required>
    </div>
    <div class="excel-field">
        <label for="shp_status">Status Pengiriman</label>
        <select id="shp_status" name="status" class="excel-input" required>
            <option value="packed" @selected(old('status', 'packed') === 'packed')>packed</option>
            <option value="shipped" @selected(old('status') === 'shipped')>shipped</option>
            <option value="delivered" @selected(old('status') === 'delivered')>delivered</option>
            <option value="returned" @selected(old('status') === 'returned')>returned</option>
        </select>
    </div>
    <div class="excel-field">
        <label for="shp_product_id">Produk (Mutasi Stok Opsional)</label>
        <select id="shp_product_id" name="product_id" class="excel-input">
            <option value="">-- Tanpa Mutasi Stok --</option>
            @foreach($products ?? [] as $prod)
                <option value="{{ $prod->id }}" @selected((string) old('product_id') === (string) $prod->id)>
                    {{ $prod->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="shp_qty">Qty</label>
        <input id="shp_qty" type="number" name="qty" class="excel-input num-col" min="1" value="{{ old('qty') }}">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Pengiriman</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Riwayat Pengiriman</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Order</th>
                <th>No. Resi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shipments ?? [] as $shp)
                @php $st = strtolower((string) $shp->status); @endphp
                <tr>
                    <td>#{{ $shp->id }}</td>
                    <td>Order #{{ $shp->order_id }}</td>
                    <td>{{ $shp->tracking_number }}</td>
                    <td>
                        <span class="status-pill {{ in_array($st, ['delivered', 'shipped'], true) ? 'status-delivered' : ($st === 'returned' ? 'status-returned' : 'status-packed') }}">
                            {{ $shp->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:14px;color:#64748b;">Belum ada data pengiriman tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
