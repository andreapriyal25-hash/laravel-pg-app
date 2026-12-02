@extends('layouts.app')

@section('page_title', 'Manajemen Kategori Katalog')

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
.excel-cat-grid { display: grid; grid-template-columns: 2.4fr auto auto; gap: 12px; align-items: end; }
.excel-edit-grid { display: grid; grid-template-columns: 2.2fr 1.1fr auto; gap: 8px; align-items: center; }
@media (max-width: 768px) {
    .excel-cat-grid, .excel-edit-grid { grid-template-columns: 1fr; }
}
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-input-sm { height: 30px; padding: 4px 7px; font-size: 12px; }
.excel-check-wrap { display: flex; align-items: center; gap: 6px; height: 34px; font-size: 13px; font-weight: 600; color: #334155; white-space: nowrap; }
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
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Manajemen Kategori Katalog</h1>
    <a href="{{ route('products.index') }}" class="excel-sub-link">Lihat Produk</a>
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

<div class="excel-section-label">Tambah Kategori Baru</div>
<form method="POST" action="{{ route('categories.store') }}" class="excel-cat-grid">
    @csrf
    <div class="excel-field">
        <label for="cat_name">Nama Kategori</label>
        <input id="cat_name" type="text" name="name" class="excel-input" placeholder="Nama kategori baru" value="{{ old('name') }}" required>
    </div>
    <div class="excel-field">
        <label class="excel-check-wrap" for="catActive">
            <input type="checkbox" name="is_active" value="1" id="catActive" @checked(old('is_active', '1'))>
            <span>Aktif</span>
        </label>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Kategori</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Daftar Kategori</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:60px;" class="num-col">ID</th>
                <th>Nama</th>
                <th>Slug</th>
                <th class="num-col">Jumlah Produk</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td class="num-col">{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td class="num-col">{{ $category->products_count }}</td>
                    <td>
                        <span class="status-pill {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td style="white-space:nowrap;">
                        <button type="button" class="excel-btn excel-btn-sm excel-btn-warning" onclick="toggleEditRow('editCat{{ $category->id }}')">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" style="display:inline;margin-left:4px;" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="excel-btn excel-btn-sm excel-btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr id="editCat{{ $category->id }}" class="excel-edit-row" style="display: none;">
                    <td colspan="6">
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="excel-edit-grid">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" class="excel-input excel-input-sm" value="{{ $category->name }}" required>
                            <select name="is_active" class="excel-input excel-input-sm">
                                <option value="1" @selected($category->is_active)>Aktif</option>
                                <option value="0" @selected(! $category->is_active)>Nonaktif</option>
                            </select>
                            <div style="display:flex;gap:6px;">
                                <button type="submit" class="excel-btn excel-btn-sm excel-btn-success">Update</button>
                                <button type="button" class="excel-btn excel-btn-sm excel-btn-secondary" onclick="toggleEditRow('editCat{{ $category->id }}')">Batal</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:14px;color:#64748b;">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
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
