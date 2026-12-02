@extends('layouts.app')

@section('title', 'Modul Finance & Settlement')
@section('page_title', 'Modul: FINANCE (SETTLEMENT ISSUED / PAID & PEMBAYARAN KELUAR)')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; align-items: end; margin-bottom: 14px; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; box-sizing: border-box; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-sm { height: 28px; padding: 0 10px; font-size: 12px; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.status-paid { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.status-issued { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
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
    <h1 class="excel-title">Settlement Pembayaran Keluar (Vendor, Channel TV &amp; Pengembang)</h1>
    <div style="font-size:13px;color:#334155;">
        Issued: <strong>Rp {{ number_format((float) ($issuedTotal ?? 0), 0, ',', '.') }}</strong> |
        Paid: <strong>Rp {{ number_format((float) ($paidSettlementTotal ?? 0), 0, ',', '.') }}</strong>
    </div>
</div>

<div class="excel-section-label">Buat Settlement Baru</div>
<form method="POST" action="{{ route('modules.finance.store') }}" class="excel-form-grid">
    @csrf
    <input type="hidden" name="action" value="create_settlement">
    <div class="excel-field">
        <label for="stl_type">Tipe Penerima</label>
        <select id="stl_type" name="recipient_type" class="excel-input" required>
            <option value="vendor">vendor</option>
            <option value="tv_channel">tv_channel</option>
            <option value="developer">developer</option>
        </select>
    </div>
    <div class="excel-field">
        <label for="stl_vendor_id">Vendor (Opsional)</label>
        <select id="stl_vendor_id" name="vendor_id" class="excel-input">
            <option value="">-- Pilih Vendor --</option>
            @foreach($vendors ?? [] as $v)
                <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="stl_channel_id">Channel TV (Opsional)</label>
        <select id="stl_channel_id" name="tv_channel_id" class="excel-input">
            <option value="">-- Pilih Channel TV --</option>
            @foreach($channels ?? [] as $ch)
                <option value="{{ $ch->id }}">{{ $ch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="stl_recipient_name">Nama Penerima</label>
        <input id="stl_recipient_name" type="text" name="recipient_name" class="excel-input" placeholder="Otomatis jika pilih vendor/channel">
    </div>
    <div class="excel-field">
        <label for="stl_ref">No. Referensi</label>
        <input id="stl_ref" type="text" name="reference_number" class="excel-input" placeholder="STL-...">
    </div>
    <div class="excel-field">
        <label for="stl_amount">Nominal (Rp)</label>
        <input id="stl_amount" type="number" step="0.01" min="0.01" name="amount" class="excel-input num-col" required>
    </div>
    <div class="excel-field">
        <label for="stl_status">Status Settlement</label>
        <select id="stl_status" name="status" class="excel-input" required>
            <option value="issued">issued</option>
            <option value="paid">paid</option>
        </select>
    </div>
    <div class="excel-field">
        <label for="stl_notes">Catatan</label>
        <input id="stl_notes" type="text" name="notes" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Settlement</button>
    </div>
</form>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Tipe</th>
                <th>Penerima</th>
                <th>No. Referensi</th>
                <th class="num-col">Nominal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($settlements ?? [] as $stl)
                <tr>
                    <td>#{{ $stl->id }}</td>
                    <td>{{ $stl->recipient_type }}</td>
                    <td>{{ $stl->recipient_name }}</td>
                    <td>{{ $stl->reference_number ?? '-' }}</td>
                    <td class="num-col"><strong>Rp {{ number_format((float) $stl->amount, 0, ',', '.') }}</strong></td>
                    <td>
                        <span class="status-pill {{ $stl->status === 'paid' ? 'status-paid' : 'status-issued' }}">
                            {{ $stl->status }}
                        </span>
                    </td>
                    <td>
                        @if($stl->status !== 'paid')
                            <form method="POST" action="{{ route('modules.finance.store') }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="action" value="mark_settlement_paid">
                                <input type="hidden" name="settlement_id" value="{{ $stl->id }}">
                                <button type="submit" class="excel-btn excel-btn-sm excel-btn-primary">Tandai Paid</button>
                            </form>
                        @else
                            <span style="color:#64748b;font-size:12px;">Lunas ({{ $stl->paid_at }})</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:14px;color:#64748b;">Belum ada data settlement pembayaran keluar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Status Settlement Order Customer (Booked / Paid)</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:80px;">Order</th>
                <th>No. Order</th>
                <th>Customer</th>
                <th class="num-col">Total</th>
                <th>Status Settlement</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders ?? [] as $ord)
                @php $stStatus = strtolower((string) ($ord->settlement_status ?: $ord->status)); @endphp
                <tr>
                    <td>#{{ $ord->id }}</td>
                    <td>{{ $ord->order_number ?? ('ORD-' . $ord->id) }}</td>
                    <td>{{ $ord->customer_name ?? '-' }}</td>
                    <td class="num-col">Rp {{ number_format((float) $ord->total_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-pill {{ $stStatus === 'paid' ? 'status-paid' : 'status-issued' }}">
                            {{ $stStatus }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('modules.finance.store') }}" style="display:flex;align-items:center;gap:6px;">
                            @csrf
                            <input type="hidden" name="action" value="update_order_settlement">
                            <input type="hidden" name="order_id" value="{{ $ord->id }}">
                            <select name="settlement_status" class="excel-input" style="width:auto;height:28px;font-size:12px;">
                                <option value="booked" @selected($stStatus === 'booked')>booked</option>
                                <option value="paid" @selected($stStatus === 'paid')>paid</option>
                            </select>
                            <button type="submit" class="excel-btn excel-btn-sm excel-btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:14px;color:#64748b;">Belum ada data order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
