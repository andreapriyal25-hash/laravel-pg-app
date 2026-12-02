@extends('layouts.app')

@section('title', 'Modul Warehouse & Fulfillment')
@section('page_title', 'Modul: WAREHOUSE (STOCK BARANG, STOCK OPNAME & STOCK MOVEMENT)')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-ship-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; align-items: end; margin-bottom: 12px; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; box-sizing: border-box; }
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

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Stock Barang</h1>
</div>
<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Barang</th>
                <th>Rak / Lokasi</th>
                <th>Satuan</th>
                <th class="num-col">Min. Stok</th>
                <th class="num-col">Stok Saat Ini</th>
                <th class="num-col">HPP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products ?? [] as $prod)
                <tr>
                    <td>{{ $prod->sku ?? ('#' . $prod->id) }}</td>
                    <td>{{ $prod->name }}</td>
                    <td>{{ $prod->rack_location ?? '-' }}</td>
                    <td>{{ $prod->unit ?? 'pcs' }}</td>
                    <td class="num-col">{{ number_format((int) ($prod->min_stock ?? 0)) }}</td>
                    <td class="num-col"><strong>{{ number_format((int) $prod->stock) }}</strong></td>
                    <td class="num-col">Rp {{ number_format((float) ($prod->cost_price ?? 0), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:14px;color:#64748b;">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Stock Opname &amp; Stock Movement</h2>
</div>

<div class="excel-section-label">Input Stock Opname (Penyesuaian Fisik)</div>
<form method="POST" action="{{ route('modules.warehouse.store') }}" class="excel-ship-grid">
    @csrf
    <input type="hidden" name="mode" value="stock_opname">
    <div class="excel-field">
        <label for="opn_product_id">Barang</label>
        <select id="opn_product_id" name="product_id" class="excel-input" required>
            @foreach($products ?? [] as $prod)
                <option value="{{ $prod->id }}">{{ $prod->name }} (Sistem: {{ (int) $prod->stock }})</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="opn_counted_stock">Stok Fisik Terhitung</label>
        <input id="opn_counted_stock" type="number" name="counted_stock" class="excel-input num-col" min="0" required>
    </div>
    <div class="excel-field">
        <label for="opn_ref">No. Dokumen / Ref</label>
        <input id="opn_ref" type="text" name="reference_code" class="excel-input" placeholder="OPN-...">
    </div>
    <div class="excel-field">
        <label for="opn_notes">Catatan</label>
        <input id="opn_notes" type="text" name="notes" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Stock Opname</button>
    </div>
</form>

<div class="excel-section-label" style="margin-top:16px;">Input Stock Movement (Masuk / Keluar)</div>
<form method="POST" action="{{ route('modules.warehouse.store') }}" class="excel-ship-grid">
    @csrf
    <input type="hidden" name="mode" value="stock_movement">
    <div class="excel-field">
        <label for="mov_product_id">Barang</label>
        <select id="mov_product_id" name="product_id" class="excel-input" required>
            @foreach($products ?? [] as $prod)
                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="mov_direction">Tipe Gerakan</label>
        <select id="mov_direction" name="direction" class="excel-input" required>
            <option value="in">Stok Masuk (IN)</option>
            <option value="out">Stok Keluar (OUT)</option>
        </select>
    </div>
    <div class="excel-field">
        <label for="mov_qty">Qty</label>
        <input id="mov_qty" type="number" name="qty" class="excel-input num-col" min="1" required>
    </div>
    <div class="excel-field">
        <label for="mov_ref">No. Dokumen / Ref</label>
        <input id="mov_ref" type="text" name="reference_code" class="excel-input" placeholder="MOV-...">
    </div>
    <div class="excel-field">
        <label for="mov_notes">Catatan</label>
        <input id="mov_notes" type="text" name="notes" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Movement</button>
    </div>
</form>

<div class="excel-section-label" style="margin-top:16px;">Riwayat Stock Movement &amp; Stock Opname</div>
<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Tipe</th>
                <th>Barang</th>
                <th class="num-col">Delta</th>
                <th>Ref</th>
                <th>Catatan / Alasan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements ?? [] as $mov)
                <tr>
                    <td>#{{ $mov->id }}</td>
                    <td><span class="status-pill status-packed">{{ $mov->movement_type ?? 'movement' }}</span></td>
                    <td>{{ $mov->product?->name ?? ('Produk #' . $mov->product_id) }}</td>
                    <td class="num-col"><strong>{{ ((int) $mov->delta) > 0 ? '+' . (int) $mov->delta : (int) $mov->delta }}</strong></td>
                    <td>{{ $mov->reference_code ?? '-' }}</td>
                    <td>{{ $mov->notes ?: ($mov->reason ?? '-') }}</td>
                    <td style="white-space:nowrap;">{{ $mov->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:14px;color:#64748b;">Belum ada mutasi stok tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Pengiriman &amp; Riwayat Shipment</h2>
</div>

<div class="excel-section-label">Catat Pengiriman Order</div>
<form method="POST" action="{{ route('modules.warehouse.store') }}" class="excel-ship-grid">
    @csrf
    <input type="hidden" name="mode" value="shipment">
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
