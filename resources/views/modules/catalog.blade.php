@extends('layouts.app')

@section('title', 'Modul Catalog & Merchandising')
@section('page_title', 'Modul: CATALOG & MERCHANDISING')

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
.excel-kpi-val { font-size: 19px; font-weight: 700; color: #0f172a; margin-top: 4px; font-variant-numeric: tabular-nums; text-align: right; }
.excel-cat-grid { display: grid; grid-template-columns: 1fr 1.8fr 1.3fr 1fr 0.8fr auto; gap: 10px; align-items: end; }
@media (max-width: 1100px) {
    .excel-cat-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-kpi-grid, .excel-cat-grid { grid-template-columns: 1fr; }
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
.mono-col { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 12px; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Modul: CATALOG &amp; MERCHANDISING</h1>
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
        <div class="excel-kpi-label">Produk Aktif</div>
        <div class="excel-kpi-val">{{ number_format((int) ($activeProductsCount ?? 0), 0, ',', '.') }}</div>
    </div>
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Total Unit Stok</div>
        <div class="excel-kpi-val">{{ number_format((int) ($totalStockUnits ?? 0), 0, ',', '.') }}</div>
    </div>
</div>

<div class="excel-section-label">Tambah Produk Katalog Baru</div>
<form method="POST" action="{{ route('modules.catalog.store') }}" class="excel-cat-grid">
    @csrf
    <div class="excel-field">
        <label for="cat_sku">SKU</label>
        <input id="cat_sku" type="text" name="sku" class="excel-input mono-col" value="{{ old('sku') }}" required>
    </div>
    <div class="excel-field">
        <label for="cat_name">Nama Produk</label>
        <input id="cat_name" type="text" name="name" class="excel-input" value="{{ old('name') }}" required>
    </div>
    <div class="excel-field">
        <label for="cat_category_id">Kategori</label>
        <select id="cat_category_id" name="category_id" class="excel-input">
            <option value="">-- Tanpa Kategori --</option>
            @foreach($categories ?? [] as $cat)
                <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="cat_price">Harga (Rp)</label>
        <input id="cat_price" type="number" name="price" class="excel-input num-col" min="0" step="1" value="{{ old('price') }}" required>
    </div>
    <div class="excel-field">
        <label for="cat_stock">Stok Awal</label>
        <input id="cat_stock" type="number" name="stock" class="excel-input num-col" min="0" value="{{ old('stock') }}" required>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Produk</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Daftar Produk Katalog</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="num-col">Harga</th>
                <th class="num-col">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products ?? [] as $prod)
                <tr>
                    <td class="mono-col"><code>{{ $prod->sku }}</code></td>
                    <td>{{ $prod->name }}</td>
                    <td>{{ $prod->category?->name ?? "-" }}</td>
                    <td class="num-col">Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</td>
                    <td class="num-col">{{ number_format((int) $prod->stock, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:14px;color:#64748b;">Belum ada data produk di katalog.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
