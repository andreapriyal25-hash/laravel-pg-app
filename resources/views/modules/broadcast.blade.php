@extends('layouts.app')

@section('title', 'Modul Broadcast & Schedule')
@section('page_title', 'Modul: BROADCAST & SCHEDULE')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-kpi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
.excel-bc-grid { display: grid; grid-template-columns: 1.4fr 1.6fr 1.4fr 1.1fr 0.85fr 0.85fr auto; gap: 10px; align-items: end; }
@media (max-width: 1150px) {
    .excel-bc-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 900px) {
    .excel-kpi-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .excel-bc-grid { grid-template-columns: 1fr; }
}
.excel-kpi-card { border: 1px solid #cbd5e1; border-radius: 4px; padding: 12px 14px; background: #f8fafc; }
.excel-kpi-label { font-size: 12px; font-weight: 600; color: #475569; }
.excel-kpi-val { font-size: 19px; font-weight: 700; color: #0f172a; margin-top: 4px; font-variant-numeric: tabular-nums; text-align: right; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Modul: BROADCAST &amp; SCHEDULE</h1>
</div>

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

<div class="excel-kpi-grid">
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Total Impressions</div>
        <div class="excel-kpi-val">{{ number_format($totalImpressions ?? 0) }}</div>
    </div>
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Total Clicks</div>
        <div class="excel-kpi-val">{{ number_format($totalClicks ?? 0) }}</div>
    </div>
    <div class="excel-kpi-card">
        <div class="excel-kpi-label">Rata-rata CTR</div>
        <div class="excel-kpi-val">{{ $avgCtr ?? 0 }}%</div>
    </div>
</div>

<div class="excel-section-label">Tambah Jadwal Siaran</div>
<form method="POST" action="{{ route('modules.broadcast.store') }}" class="excel-bc-grid">
    @csrf
    <div class="excel-field">
        <label for="bc_channel_id">Channel TV</label>
        <select id="bc_channel_id" name="tv_channel_id" class="excel-input" required>
            @foreach($channels ?? [] as $ch)
                <option value="{{ $ch->id }}" @selected((string) old('tv_channel_id') === (string) $ch->id)>
                    {{ $ch->name }} ({{ $ch->code }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="bc_program_title">Judul Program</label>
        <input id="bc_program_title" type="text" name="program_title" class="excel-input" value="{{ old('program_title') }}" required>
    </div>
    <div class="excel-field">
        <label for="bc_product_id">Produk Tayang (Opsional)</label>
        <select id="bc_product_id" name="product_id" class="excel-input">
            <option value="">-- Umum --</option>
            @foreach($products ?? [] as $prod)
                <option value="{{ $prod->id }}" @selected((string) old('product_id') === (string) $prod->id)>
                    {{ $prod->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="bc_broadcast_date">Tanggal Tayang</label>
        <input id="bc_broadcast_date" type="date" name="broadcast_date" class="excel-input" value="{{ old('broadcast_date', now()->toDateString()) }}" required>
    </div>
    <div class="excel-field">
        <label for="bc_start_time">Mulai</label>
        <input id="bc_start_time" type="time" name="start_time" class="excel-input" value="{{ old('start_time', '21:00') }}" required>
    </div>
    <div class="excel-field">
        <label for="bc_end_time">Selesai</label>
        <input id="bc_end_time" type="time" name="end_time" class="excel-input" value="{{ old('end_time', '22:00') }}" required>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Jadwal</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Daftar Jadwal Siaran</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Channel</th>
                <th>Program</th>
                <th class="num-col">CTR</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules ?? [] as $sc)
                <tr>
                    <td style="white-space:nowrap;">{{ optional($sc->broadcast_date)->format('Y-m-d') ?? $sc->broadcast_date }}</td>
                    <td style="white-space:nowrap;">{{ substr((string) $sc->start_time, 0, 5) }} - {{ substr((string) $sc->end_time, 0, 5) }}</td>
                    <td>{{ $sc->channel?->name ?? "-" }}</td>
                    <td>{{ $sc->program_title }}</td>
                    <td class="num-col"><strong>{{ $sc->ctr_percentage }}%</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:14px;color:#64748b;">Belum ada jadwal siaran tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
