@extends('layouts.app')

@section('title', 'Modul Reporting & Audit Log')
@section('page_title', 'Modul: REPORTING & AUDIT LOG')

@section('content')
<div style="display:grid;gap:20px;">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Pembayaran Paid</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">Rp {{ number_format($totalPaid ?? 0, 0, ',', '.') }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Pembayaran Pending</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">Rp {{ number_format($totalPendingPayments ?? 0, 0, ',', '.') }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Total Shipment</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ $shipmentsCount ?? 0 }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Mutasi Stok</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ $movementsCount ?? 0 }}</div>
        </div>
    </div>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">User</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Action</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Payload</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogs ?? [] as $log)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">#{{ $log->id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->user?->name ?? ("User #" . ($log->user_id ?? "-")) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->action }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;"><code>{{ json_encode($log->payload) }}</code></td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:14px;text-align:center;color:#64748b;">Belum ada log audit tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
