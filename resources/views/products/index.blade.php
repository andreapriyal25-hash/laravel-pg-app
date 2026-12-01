@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Katalog Produk</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Kategori</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Cari SKU atau nama produk..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-link">Reset</a>
        </div>
    </form>

    <form method="POST" action="{{ route('products.store') }}" class="row g-2 mb-4 border p-3 rounded">
        @csrf
        <div class="col-md-2">
            <input type="text" name="sku" class="form-control" placeholder="SKU" value="{{ old('sku') }}" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Nama Produk" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Tanpa Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="Harga" value="{{ old('price', 0) }}" required>
        </div>
        <div class="col-md-1">
            <input type="number" min="0" name="stock" class="form-control" placeholder="Stok" value="{{ old('stock', 0) }}" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah Produk</button>
        </div>
    </form>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Vendor</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><code>{{ $product->sku }}</code></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ $product->vendor->name ?? ('Vendor #' . $product->vendor_id) }}</td>
                    <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning" onclick="toggleEditRow('editProd{{ $product->id }}')">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr id="editProd{{ $product->id }}" style="display: none;">
                    <td colspan="8" class="bg-light">
                        <form method="POST" action="{{ route('products.update', $product) }}" class="row g-2 align-items-center">
                            @csrf
                            @method('PUT')
                            <div class="col-md-2">
                                <input type="text" name="sku" class="form-control form-control-sm" value="{{ $product->sku }}" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="name" class="form-control form-control-sm" value="{{ $product->name }}" required>
                            </div>
                            <div class="col-md-2">
                                <select name="category_id" class="form-select form-select-sm">
                                    <option value="">Tanpa Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) $product->category_id === (string) $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <input type="number" step="0.01" min="0" name="price" class="form-control form-control-sm" value="{{ $product->price }}" required>
                            </div>
                            <div class="col-md-1">
                                <input type="number" min="0" name="stock" class="form-control form-control-sm" value="{{ $product->stock }}" required>
                            </div>
                            <div class="col-md-1">
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="1" @selected($product->is_active)>Aktif</option>
                                    <option value="0" @selected(! $product->is_active)>Off</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditRow('editProd{{ $product->id }}')">Batal</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada produk yang cocok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>

<script>
    function toggleEditRow(id) {
        const row = document.getElementById(id);
        if (!row) return;
        row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
    }
</script>
@endsection
