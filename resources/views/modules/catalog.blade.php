@extends('layouts.app')

@section('title', 'Modul Master Data')
@section('page_title', 'Modul: MASTER DATA (BARANG, KATEGORI, VENDOR & CHANNEL TV)')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin: 12px 0 8px; }
.excel-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; align-items: end; margin-bottom: 12px; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; box-sizing: border-box; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #1e40af; background: #1d4ed8; color: #fff; white-space: nowrap; }
.excel-btn:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; margin-top: 8px; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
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
    <h1 class="excel-title">Master Barang</h1>
    <div style="font-size:13px;color:#334155;">
        Produk Aktif: <strong>{{ number_format((int) ($activeProductsCount ?? 0)) }}</strong> |
        Total Unit Stok: <strong>{{ number_format((int) ($totalStockUnits ?? 0)) }}</strong>
    </div>
</div>

<form method="POST" action="{{ route('modules.master-data.store') }}" class="excel-grid">
    @csrf
    <input type="hidden" name="entity" value="product">
    <div class="excel-field">
        <label for="prod_sku">SKU</label>
        <input id="prod_sku" type="text" name="sku" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="prod_name">Nama Barang</label>
        <input id="prod_name" type="text" name="name" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="prod_unit">Satuan</label>
        <input id="prod_unit" type="text" name="unit" class="excel-input" value="pcs">
    </div>
    <div class="excel-field">
        <label for="prod_cat">Kategori</label>
        <select id="prod_cat" name="category_id" class="excel-input">
            <option value="">-- Kategori --</option>
            @foreach($categories ?? [] as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="prod_vendor">Vendor</label>
        <select id="prod_vendor" name="vendor_id" class="excel-input">
            <option value="">-- Vendor --</option>
            @foreach($vendors ?? [] as $v)
                <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="prod_cost">HPP (Rp)</label>
        <input id="prod_cost" type="number" step="0.01" min="0" name="cost_price" class="excel-input num-col" value="0">
    </div>
    <div class="excel-field">
        <label for="prod_price">Harga Jual (Rp)</label>
        <input id="prod_price" type="number" step="0.01" min="0" name="price" class="excel-input num-col" required>
    </div>
    <div class="excel-field">
        <label for="prod_stock">Stok Awal</label>
        <input id="prod_stock" type="number" min="0" name="stock" class="excel-input num-col" value="0" required>
    </div>
    <div class="excel-field">
        <label for="prod_min_stock">Min. Stok</label>
        <input id="prod_min_stock" type="number" min="0" name="min_stock" class="excel-input num-col" value="0">
    </div>
    <div class="excel-field">
        <label for="prod_rack">Lokasi Rak</label>
        <input id="prod_rack" type="text" name="rack_location" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Simpan Barang</button>
    </div>
</form>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Kategori</th>
                <th>Vendor</th>
                <th>Rak</th>
                <th class="num-col">HPP</th>
                <th class="num-col">Harga Jual</th>
                <th class="num-col">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products ?? [] as $prod)
                <tr>
                    <td><code>{{ $prod->sku }}</code></td>
                    <td>{{ $prod->name }}</td>
                    <td>{{ $prod->unit ?? 'pcs' }}</td>
                    <td>{{ $prod->category?->name ?? '-' }}</td>
                    <td>{{ $prod->vendor?->name ?? '-' }}</td>
                    <td>{{ $prod->rack_location ?? '-' }}</td>
                    <td class="num-col">Rp {{ number_format((float) ($prod->cost_price ?? 0), 0, ',', '.') }}</td>
                    <td class="num-col">Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</td>
                    <td class="num-col"><strong>{{ number_format((int) $prod->stock) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:14px;color:#64748b;">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Master Kategori, Vendor &amp; Channel TV</h2>
</div>

<div class="excel-section-label">Tambah Kategori</div>
<form method="POST" action="{{ route('modules.master-data.store') }}" class="excel-grid">
    @csrf
    <input type="hidden" name="entity" value="category">
    <div class="excel-field">
        <label for="cat_name">Nama Kategori</label>
        <input id="cat_name" type="text" name="name" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="cat_slug">Slug (Opsional)</label>
        <input id="cat_slug" type="text" name="slug" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Simpan Kategori</button>
    </div>
</form>

<div class="excel-section-label">Tambah Vendor</div>
<form method="POST" action="{{ route('modules.master-data.store') }}" class="excel-grid">
    @csrf
    <input type="hidden" name="entity" value="vendor">
    <div class="excel-field">
        <label for="vnd_name">Nama Vendor</label>
        <input id="vnd_name" type="text" name="name" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="vnd_contact">Kontak</label>
        <input id="vnd_contact" type="text" name="contact_name" class="excel-input">
    </div>
    <div class="excel-field">
        <label for="vnd_phone">Telepon</label>
        <input id="vnd_phone" type="text" name="phone" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Simpan Vendor</button>
    </div>
</form>

<div class="excel-section-label">Tambah Channel TV</div>
<form method="POST" action="{{ route('modules.master-data.store') }}" class="excel-grid">
    @csrf
    <input type="hidden" name="entity" value="tv_channel">
    <div class="excel-field">
        <label for="ch_code">Kode Channel</label>
        <input id="ch_code" type="text" name="code" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="ch_name">Nama Channel TV</label>
        <input id="ch_name" type="text" name="name" class="excel-input" required>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Simpan Channel TV</button>
    </div>
</form>
</div>
@endsection
