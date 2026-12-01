@extends('layouts.app')

@section('content')
<div style="padding:20px;">
    <h2>Dashboard Ringkasan TV Commerce &amp; Order</h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;margin-bottom:22px;">
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">CTR Siaran Keseluruhan</div>
            <div style="font-size:22px;font-weight:700;margin-top:4px;">{{ number_format($overallCtr ?? 0, 2) }}%</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">{{ number_format($totalClicks ?? 0) }} klik / {{ number_format($totalImpressions ?? 0) }} impresi</div>
        </div>

        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Order Paid / Booked</div>
            <div style="font-size:22px;font-weight:700;margin-top:4px;">{{ $paidOrders ?? 0 }} Paid / {{ $bookedOrders ?? 0 }} Booked</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Total {{ $totalOrders ?? 0 }} order ({{ $cancelledOrders ?? 0 }} cancelled)</div>
        </div>

        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Omzet Paid</div>
            <div style="font-size:22px;font-weight:700;margin-top:4px;">Rp {{ number_format((float) ($paidRevenue ?? 0), 0, ',', '.') }}</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Pipeline Booked: Rp {{ number_format((float) ($bookedRevenue ?? 0), 0, ',', '.') }}</div>
        </div>

        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Katalog Produk Aktif</div>
            <div style="font-size:22px;font-weight:700;margin-top:4px;">{{ $activeProductsCount ?? 0 }} SKU</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Siap diatribusikan ke slot TV</div>
        </div>
    </div>

    <h3>Performa per Channel TV</h3>
    <table style="width:100%;border-collapse:collapse;background:#fff;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th style="padding:10px;border:1px solid #e2e8f0;">Channel</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Slot Tayang</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Impresi</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Klik</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">CTR (%)</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Order Booked</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Order Paid</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Omzet Paid</th>
            </tr>
        </thead>
        <tbody>
            @forelse($channelPerformance ?? [] as $row)
                @php
                    $imp = (int) ($row->schedules_sum_impressions ?? 0);
                    $clk = (int) ($row->schedules_sum_clicks ?? 0);
                    $ctr = $imp > 0 ? round(($clk / $imp) * 100, 2) : 0.0;
                @endphp
                <tr>
                    <td style="padding:10px;border:1px solid #e2e8f0;"><strong>{{ $row->code }}</strong> - {{ $row->name }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $row->schedules_count ?? 0 }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ number_format($imp) }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ number_format($clk) }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;"><strong>{{ number_format($ctr, 2) }}%</strong></td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $row->booked_orders_count ?? 0 }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $row->paid_orders_count ?? 0 }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">Rp {{ number_format((float) ($row->paid_revenue ?? 0), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:14px;text-align:center;border:1px solid #e2e8f0;color:#64748b;">Belum ada data performa Channel TV.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
