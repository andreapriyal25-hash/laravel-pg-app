@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Manajemen Kategori Katalog</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Produk</a>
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

    <form method="POST" action="{{ route('categories.store') }}" class="row g-2 mb-4">
        @csrf
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-3 d-flex align-items-center">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="catActive" checked>
                <label class="form-check-label" for="catActive">Aktif</label>
            </div>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Simpan Kategori</button>
        </div>
    </form>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Slug</th>
                <th>Jumlah Produk</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->products_count }}</td>
                    <td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning" onclick="toggleEditRow('editCat{{ $category->id }}')">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr id="editCat{{ $category->id }}" style="display: none;">
                    <td colspan="6" class="bg-light">
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="row g-2 align-items-center">
                            @csrf
                            @method('PUT')
                            <div class="col-md-5">
                                <input type="text" name="name" class="form-control form-control-sm" value="{{ $category->name }}" required>
                            </div>
                            <div class="col-md-3">
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="1" @selected($category->is_active)>Aktif</option>
                                    <option value="0" @selected(! $category->is_active)>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-sm btn-success">Update</button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleEditRow('editCat{{ $category->id }}')">Batal</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function toggleEditRow(id) {
        const row = document.getElementById(id);
        if (!row) return;
        row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
    }
</script>
@endsection
