@extends('layouts.app')

@section('page_title', 'Katalog Produk')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-sub-link { padding: 6px 12px; border: 1px solid #94a3b8; border-radius: 4px; color: #0f172a; text-decoration: none; font-size: 13px; background: #f8fafc; font-weight: 500; }
.excel-sub-link:hover { background: #e2e8f0; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-filter-grid { display: grid; grid-template-columns: 2.2fr 1.5fr auto; gap: 10px; align-items: end; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px dashed #cbd5e1; }
.excel-add-grid { display: grid; grid-template-columns: 1.1fr 2fr 1.3fr 1fr 0.8fr auto; gap: 10px; align-items: end; }
.excel-edit-grid { display: grid; grid-template-columns: 1.1fr 1.8fr 1.2fr 1fr 0.8fr 0.8fr auto; gap: 8px; align-items: center; }
@media (max-width: 1100px) {
    .excel-filter-grid, .excel-add-grid, .excel-edit-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-filter-grid, .excel-add-grid, .excel-edit-grid { grid-template-columns: 1fr; }
}
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-input-sm { height: 30px; padding: 4px 7px; font-size: 12px; }
.excel-actions-inline { display: flex; align-items: center; gap: 8px; height: 34px; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-sm { height: 30px; padding: 0 10px; font-size: 12px; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
.excel-btn-secondary { background: #475569; color: #fff; border-color: #334155; }
.excel-btn-secondary:hover { background: #334155; }
.excel-btn-success { background: #15803d; color: #fff; border-color: #166534; }
.excel-btn-success:hover { background: #166534; }
.excel-btn-warning { background: #fef08a; color: #854d0e; border-color: #eab308; }
.excel-btn-warning:hover { background: #fde047; }
.excel-btn-danger { background: #fff; color: #b91c1c; border-color: #fca5a5; }
.excel-btn-danger:hover { background: #fee2e2; }
.excel-reset-link { font-size: 13px; color: #1d4ed8; text-decoration: none; font-weight: 500; }
.excel-reset-link:hover { text-decoration: underline; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.excel-edit-row td { background: #f1f5f9; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.status-active { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.status-inactive { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
.excel-pagination { margin-top: 12px; display: flex; justify-content: flex-end; }
.excel-pagination nav { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
.excel-pagination svg { width: 16px; height: 16px; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Katalog Produk</h1>
    <a href="{{ route('categories.index') }}" class="excel-sub-link">Kelola Kategori</a>
</div>

@if (session('status'))
    <div class="excel-alert-ok">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="excel-alert-err">
        <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="excel-section-label">Filter Katalog</div>
<form method="GET" action="{{ route('products.index') }}" class="excel-filter-grid">
    <div class="excel-field">
        <label for="filter_search">Pencarian (SKU / Nama)</label>
        <input id="filter_search" type="text" name="search" class="excel-input" placeholder="Cari SKU atau nama produk..." value="{{ request('search') }}">
    </div>
    <div class="excel-field">
        <label for="filter_category">Kategori</label>
        <select id="filter_category" name="category_id" class="excel-input">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <div class="excel-actions-inline">
            <button type="submit" class="excel-btn excel-btn-secondary">Filter</button>
            <a href="{{ route('products.index') }}" class="excel-reset-link">Reset</a>
        </div>
    </div>
</form>

<div class="excel-section-label">Input Produk Baru</div>
<form method="POST" action="{{ route('products.store') }}" class="excel-add-grid">
    @csrf
    <div class="excel-field">
        <label for="add_sku">SKU</label>
        <input id="add_sku" type="text" name="sku" class="excel-input" placeholder="SKU" value="{{ old('sku') }}" required>
    </div>
    <div class="excel-field">
        <label for="add_name">Nama Produk</label>
        <input id="add_name" type="text" name="name" class="excel-input" placeholder="Nama Produk" value="{{ old('name') }}" required>
    </div>
    <div class="excel-field">
        <label for="add_category">Kategori</label>
        <select id="add_category" name="category_id" class="excel-input">
            <option value="">Tanpa Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="add_price">Harga (Rp)</label>
        <input id="add_price" type="number" step="0.01" min="0" name="price" class="excel-input num-col" placeholder="Harga" value="{{ old('price', 0) }}" required>
    </div>
    <div class="excel-field">
        <label for="add_stock">Stok</label>
        <input id="add_stock" type="number" min="0" name="stock" class="excel-input num-col" placeholder="Stok" value="{{ old('stock', 0) }}" required>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Tambah Produk</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Daftar Produk</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:45px;">No</th>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Vendor</th>
                <th class="num-col">Harga</th>
                <th class="num-col">Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $idx => $product)
                <tr>
                    <td class="num-col">{{ method_exists($products, 'firstItem') ? ($products->firstItem() + $idx) : ($idx + 1) }}</td>
                    <td><code>{{ $product->sku }}</code></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ $product->vendor->name ?? ('Vendor #' . $product->vendor_id) }}</td>
                    <td class="num-col">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                    <td class="num-col">{{ $product->stock }}</td>
                    <td>
                        <span class="status-pill {{ $product->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td style="white-space:nowrap;">
                        <button type="button" class="excel-btn excel-btn-sm excel-btn-warning" onclick="toggleEditRow('editProd{{ $product->id }}')">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" style="display:inline;margin-left:4px;" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="excel-btn excel-btn-sm excel-btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr id="editProd{{ $product->id }}" class="excel-edit-row" style="display: none;">
                    <td colspan="9">
                        <form method="POST" action="{{ route('products.update', $product) }}" class="excel-edit-grid">
                            @csrf
                            @method('PUT')
                            <input type="text" name="sku" class="excel-input excel-input-sm" value="{{ $product->sku }}" required>
                            <input type="text" name="name" class="excel-input excel-input-sm" value="{{ $product->name }}" required>
                            <select name="category_id" class="excel-input excel-input-sm">
                                <option value="">Tanpa Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) $product->category_id === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" step="0.01" min="0" name="price" class="excel-input excel-input-sm num-col" value="{{ $product->price }}" required>
                            <input type="number" min="0" name="stock" class="excel-input excel-input-sm num-col" value="{{ $product->stock }}" required>
                            <select name="is_active" class="excel-input excel-input-sm">
                                <option value="1" @selected($product->is_active)>Aktif</option>
                                <option value="0" @selected(! $product->is_active)>Off</option>
                            </select>
                            <div style="display:flex;gap:6px;">
                                <button type="submit" class="excel-btn excel-btn-sm excel-btn-success">Simpan</button>
                                <button type="button" class="excel-btn excel-btn-sm excel-btn-secondary" onclick="toggleEditRow('editProd{{ $product->id }}')">Batal</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:14px;color:#64748b;">Tidak ada produk yang cocok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="excel-pagination">
    {{ $products->links() }}
</div>
</div>

<script>
function toggleEditRow(id) {
    const row = document.getElementById(id);
    if (!row) return;
    row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
}
</script>
@endsection
