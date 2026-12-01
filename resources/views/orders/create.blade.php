@extends('layouts.app')

@section('page_title', 'Order & Validasi Stok')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 20px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-back-link { padding: 6px 12px; border: 1px solid #94a3b8; border-radius: 4px; color: #0f172a; text-decoration: none; font-size: 13px; background: #f8fafc; font-weight: 500; }
.excel-back-link:hover { background: #e2e8f0; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-form-grid { display: grid; grid-template-columns: 2.2fr 0.8fr 1.3fr 1.4fr 0.9fr auto; gap: 10px; align-items: end; }
@media (max-width: 1100px) { .excel-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .excel-form-grid { grid-template-columns: 1fr; } }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 36px; padding: 6px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn-submit { height: 36px; padding: 0 16px; background: #1d4ed8; color: #fff; border: 1px solid #1e40af; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.excel-btn-submit:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.status-paid { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.status-booked, .status-pending { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
.status-cancelled { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.btn-paid { padding: 4px 8px; background: #15803d; color: #fff; border: none; border-radius: 4px; font-size: 12px; cursor: pointer; }
.btn-cancel { padding: 4px 8px; background: #fff; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 4px; font-size: 12px; cursor: pointer; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Buat Order &amp; Validasi Stok</h1>
    <a href="{{ route('products.index') }}" class="excel-back-link">Kembali ke Katalog</a>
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

<form method="POST" action="{{ route('orders.store') }}" class="excel-form-grid">
    @csrf
    <div class="excel-field">
        <label for="product_id">Produk Aktif (SKU &amp; Stok)</label>
        <select id="product_id" name="product_id" class="excel-input" required>
            <option value="">-- Pilih Produk --</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>
                    [{{ $product->sku }}] {{ $product->name }} — Stok: {{ $product->stock }} — Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="excel-field">
        <label for="quantity">Qty</label>
        <input id="quantity" type="number" name="quantity" min="1" class="excel-input num-col" value="{{ old('quantity', 1) }}" required>
    </div>

    <div class="excel-field">
        <label for="tv_channel_id">Channel TV</label>
        <select id="tv_channel_id" name="tv_channel_id" class="excel-input">
            <option value="">Channel TV (Opsional)</option>
            @foreach($tvChannels ?? [] as $ch)
                <option value="{{ $ch->id }}" @selected((string) old('tv_channel_id') === (string) $ch->id)>{{ $ch->code }} - {{ $ch->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="excel-field">
        <label for="broadcast_schedule_id">Jadwal Siaran</label>
        <select id="broadcast_schedule_id" name="broadcast_schedule_id" class="excel-input">
            <option value="">Jadwal Siaran (Opsional)</option>
            @foreach($schedules ?? [] as $sc)
                <option value="{{ $sc->id }}" @selected((string) old('broadcast_schedule_id') === (string) $sc->id)>{{ $sc->broadcast_date }} {{ substr((string) $sc->start_time, 0, 5) }} ({{ $sc->channel?->code ?? 'TV' }})</option>
            @endforeach
        </select>
    </div>

    <div class="excel-field">
        <label for="status">Status</label>
        <select id="status" name="status" class="excel-input">
            <option value="booked" @selected(old('status', 'booked') === 'booked')>Booked</option>
            <option value="paid" @selected(old('status') === 'paid')>Paid</option>
        </select>
    </div>

    <div class="excel-field">
        <button type="submit" class="excel-btn-submit">Proses Order</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Order Terbaru</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:45px;">No</th>
                <th>No. Order</th>
                <th>Item</th>
                <th class="num-col">Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentOrders as $idx => $order)
                @php $st = strtolower((string) ($order->status ?? 'pending')); @endphp
                <tr>
                    <td class="num-col">{{ $idx + 1 }}</td>
                    <td><code>{{ $order->order_number }}</code></td>
                    <td>
                        @foreach ($order->items as $item)
                            <div>{{ $item->product->sku ?? ('Produk #' . $item->product_id) }} &times; {{ $item->quantity }}</div>
                        @endforeach
                    </td>
                    <td class="num-col">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-pill {{ $st === 'paid' ? 'status-paid' : ($st === 'cancelled' ? 'status-cancelled' : 'status-booked') }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>
                        @if ($st !== 'cancelled')
                            @if ($st !== 'paid')
                                <form method="POST" action="{{ route('orders.paid', $order) }}" style="display:inline;margin-right:4px;">
                                    @csrf
                                    <button type="submit" class="btn-paid">Tandai Paid</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('orders.cancel', $order) }}" style="display:inline;" onsubmit="return confirm('Batalkan order ini dan kembalikan stok?')">
                                @csrf
                                <button type="submit" class="btn-cancel">Batalkan</button>
                            </form>
                        @else
                            <span style="color:#64748b;font-size:12px;">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:14px;color:#64748b;">Belum ada order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
