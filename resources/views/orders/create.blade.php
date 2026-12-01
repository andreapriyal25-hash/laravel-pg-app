@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Buat Order &amp; Validasi Stok</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Katalog</a>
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

    <form method="POST" action="{{ route('orders.store') }}" class="row g-2 mb-4 border p-3 rounded">
        @csrf
        <div class="col-md-6">
            <label class="form-label">Produk Aktif</label>
            <select name="product_id" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>
                        [{{ $product->sku }}] {{ $product->name }} — Stok: {{ $product->stock }} — Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jumlah (Qty)</label>
            <input type="number" name="quantity" min="1" class="form-control" value="{{ old('quantity', 1) }}" required>
            <select name="tv_channel_id" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">Channel TV (Opsional)</option>
            @foreach($tvChannels ?? [] as $ch)
                <option value="{{ $ch->id }}">{{ $ch->code }} - {{ $ch->name }}</option>
            @endforeach
        </select>
        <select name="broadcast_schedule_id" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">Jadwal Siaran (Opsional)</option>
            @foreach($schedules ?? [] as $sc)
                <option value="{{ $sc->id }}">{{ $sc->broadcast_date }} {{ substr((string) $sc->start_time, 0, 5) }} ({{ $sc->channel?->code ?? 'TV' }})</option>
            @endforeach
        </select>
        <select name="status" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="booked">Booked</option>
            <option value="paid">Paid</option>
        </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Proses Order</button>
        </div>
    </form>

    <h2 class="h5 mb-2">Order Terbaru</h2>
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Item</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentOrders as $order)
                <tr>
                    <td><code>{{ $order->order_number }}</code></td>
                    <td>
                        @foreach ($order->items as $item)
                            <div>{{ $item->product->sku ?? ('Produk #' . $item->product_id) }} &times; {{ $item->quantity }}</div>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        @if ($order->status !== 'cancelled')
@if(($order->status ?? '') !== 'paid' && ($order->status ?? '') !== 'cancelled')
<form method="POST" action="{{ route('orders.paid', $order) }}" style="display:inline;margin-right:4px;">
    @csrf
    <button type="submit" style="padding:4px 8px;background:#15803d;color:#fff;border:none;border-radius:4px;cursor:pointer;">Tandai Paid</button>
</form>
@endif
                            <form method="POST" action="{{ route('orders.cancel', $order) }}" class="d-inline" onsubmit="return confirm('Batalkan order ini dan kembalikan stok?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                            </form>
                        @else
                            <span class="text-muted small">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
