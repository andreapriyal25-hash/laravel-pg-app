@extends('layouts.app')

@section('title', 'Modul Fulfillment & Pengiriman')
@section('page_title', 'Modul: FULFILLMENT & PENGIRIMAN')

@section('content')
<div style="display:grid;gap:20px;">
    @if(session('status'))
        <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('modules.fulfillment.store') }}" style="background:#fff;padding:16px;border:1px solid #e2e8f0;border-radius:8px;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Order Aktif</label>
            <select name="order_id" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                @foreach($orders ?? [] as $ord)
                    <option value="{{ $ord->id }}">Order #{{ $ord->id }} ({{ strtoupper($ord->status) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">No. Resi (Tracking)</label>
            <input type="text" name="tracking_number" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Status Pengiriman</label>
            <select name="status" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="packed">packed</option>
                <option value="shipped">shipped</option>
                <option value="delivered">delivered</option>
                <option value="returned">returned</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Produk (Mutasi Stok Opsional)</label>
            <select name="product_id" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Tanpa Mutasi Stok --</option>
                @foreach($products ?? [] as $prod)
                    <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Qty</label>
            <input type="number" name="qty" min="1" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <button type="submit" style="padding:9px 16px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan Pengiriman</button>
        </div>
    </form>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Order</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">No. Resi</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments ?? [] as $shp)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">#{{ $shp->id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">Order #{{ $shp->order_id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $shp->tracking_number }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $shp->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:14px;text-align:center;color:#64748b;">Belum ada data pengiriman tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
