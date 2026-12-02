@extends('layouts.app')

@section('title', 'Modul Sales')
@section('page_title', 'Modul: SALES (KALENDER PENJUALAN & GRAFIK TREN)')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-input { height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #1e40af; background: #1d4ed8; color: #fff; }
.excel-btn:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: top; color: #0f172a; }
.cal-table td { min-width: 110px; height: 78px; }
.cal-day-num { font-weight: 700; font-size: 12px; color: #334155; margin-bottom: 4px; }
.cal-val { font-size: 12px; font-weight: 700; color: #1d4ed8; font-variant-numeric: tabular-nums; }
.cal-sub { font-size: 11px; color: #475569; margin-top: 2px; }
.trend-chart { display: flex; align-items: flex-end; gap: 4px; height: 180px; padding: 12px; border: 1px solid #cbd5e1; border-radius: 4px; background: #f8fafc; overflow-x: auto; }
.trend-col { flex: 1 0 18px; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; }
.trend-bar { width: 100%; max-width: 24px; background: #1d4ed8; border-radius: 3px 3px 0 0; min-height: 2px; }
.trend-label { font-size: 10px; color: #475569; margin-top: 4px; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Kalender Penjualan ({{ $monthStart->translatedFormat('F Y') }})</h1>
    <form method="GET" action="{{ route('modules.sales.index') }}" style="display:flex;align-items:center;gap:8px;">
        <label for="sales_month" style="font-size:12px;font-weight:600;color:#334155;">Bulan:</label>
        <input id="sales_month" type="month" name="month" value="{{ $monthStart->format('Y-m') }}" class="excel-input">
        <button type="submit" class="excel-btn">Tampilkan</button>
    </form>
</div>

<div style="margin-bottom:12px;font-size:13px;color:#334155;">
    Total Order: <strong>{{ number_format((int) ($monthOrderCount ?? 0)) }}</strong> |
    Omzet Bulan Ini: <strong>Rp {{ number_format((float) ($monthTotalRevenue ?? 0), 0, ',', '.') }}</strong> |
    Paid: <strong>Rp {{ number_format((float) ($monthPaidRevenue ?? 0), 0, ',', '.') }}</strong>
</div>

<div class="excel-table-wrap">
    <table class="excel-table cal-table">
        <thead>
            <tr>
                <th>Min</th>
                <th>Sen</th>
                <th>Sel</th>
                <th>Rab</th>
                <th>Kam</th>
                <th>Jum</th>
                <th>Sab</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calendarWeeks ?? [] as $week)
                <tr>
                    @foreach($week as $cell)
                        @if($cell === null)
                            <td style="background:#f8fafc;"></td>
                        @else
                            <td>
                                <div class="cal-day-num">{{ $cell['day'] }}</div>
                                @if(($cell['order_count'] ?? 0) > 0)
                                    <div class="cal-val">Rp {{ number_format((float) $cell['total_revenue'], 0, ',', '.') }}</div>
                                    <div class="cal-sub">{{ $cell['order_count'] }} order (Paid: {{ $cell['paid_count'] }})</div>
                                @else
                                    <div class="cal-sub" style="color:#94a3b8;">-</div>
                                @endif
                            </td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Grafik Tren Omzet Harian ({{ $monthStart->format('Y-m') }})</h2>
</div>

@php $maxRev = max(1.0, (float) ($maxDailyRevenue ?? 1.0)); @endphp
<div class="trend-chart">
    @foreach($dailySeries ?? [] as $pt)
        @php $pct = min(100, max(2, round(((float) $pt['total_revenue'] / $maxRev) * 100))); @endphp
        <div class="trend-col" title="{{ $pt['date'] }}: Rp {{ number_format((float) $pt['total_revenue'], 0, ',', '.') }} ({{ $pt['order_count'] }} order)">
            <div class="trend-bar" style="height: {{ $pct }}%;"></div>
            <div class="trend-label">{{ $pt['day'] }}</div>
        </div>
    @endforeach
</div>
</div>
@endsection
