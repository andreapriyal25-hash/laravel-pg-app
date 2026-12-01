@extends('layouts.app')

@section('title', 'Modul Catalog & Merchandising')
@section('page_title', 'Modul: CATALOG & MERCHANDISING')

@section('content')
<div style="display:grid;gap:20px;">
    @if(session('status'))
        <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;">
            {{ session('status') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Produk Aktif</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ $activeProductsCount ?? 0 }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Total Unit Stok</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ $totalStockUnits ?? 0 }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('modules.catalog.store') }}" style="background:#fff;padding:16px;border:1px solid #e2e8f0;border-radius:8px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;align-items:end;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">SKU</label>
            <input type="text" name="sku" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Nama Produk</label>
            <input type="text" name="name" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Kategori</label>
            <select name="category_id" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Tanpa Kategori --</option>
                @foreach($categories ?? [] as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Harga (Rp)</label>
            <input type="number" name="price" min="0" step="1" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Stok Awal</label>
            <input type="number" name="stock" min="0" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <button type="submit" style="padding:9px 16px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan Produk</button>
        </div>
    </form>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">SKU</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Nama Produk</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Kategori</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Harga</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products ?? [] as $prod)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;"><code>{{ $prod->sku }}</code></td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $prod->name }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $prod->category?->name ?? "-" }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $prod->stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:14px;text-align:center;color:#64748b;">Belum ada data produk di katalog.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
