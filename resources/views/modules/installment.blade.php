@extends('layouts.app')

@section('title', 'Modul Installment & Pembayaran')
@section('page_title', 'Modul: INSTALLMENT & PEMBAYARAN')

@section('content')
<div style="display:grid;gap:20px;">
    @if(session('status'))
        <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;">
            {{ session('status') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Total Pembayaran Terverifikasi (Paid)</div>
            <div style="font-size:20px;font-weight:700;margin-top:4px;">Rp {{ number_format($totalCollected ?? 0, 0, ',', '.') }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Order Status Booked</div>
            <div style="font-size:20px;font-weight:700;margin-top:4px;">{{ $pendingOrdersCount ?? 0 }} Order</div>
        </div>
    </div>

    <form method="POST" action="{{ route('modules.installment.store') }}" style="background:#fff;padding:16px;border:1px solid #e2e8f0;border-radius:8px;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Order Aktif</label>
            <select name="order_id" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                @foreach($orders ?? [] as $ord)
                    <option value="{{ $ord->id }}">
                        #{{ $ord->id }} ({{ strtoupper($ord->status) }}) - Total Rp {{ number_format((float) $ord->total_amount, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Metode Pembayaran</label>
            <input type="text" name="method" value="transfer_bank" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Nominal (Rp)</label>
            <input type="number" name="amount" step="0.01" min="0.01" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Status Pembayaran</label>
            <select name="status" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="paid">paid</option>
                <option value="pending">pending</option>
                <option value="failed">failed</option>
            </select>
        </div>
        <div>
            <button type="submit" style="padding:9px 16px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan Pembayaran</button>
        </div>
    </form>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Order</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Channel TV</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Metode</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Nominal</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments ?? [] as $pmt)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">#{{ $pmt->id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">Order #{{ $pmt->order_id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $pmt->order?->tvChannel?->code ?? "-" }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $pmt->method }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">Rp {{ number_format((float) $pmt->amount, 0, ',', '.') }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $pmt->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:14px;text-align:center;color:#64748b;">Belum ada data pembayaran tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
