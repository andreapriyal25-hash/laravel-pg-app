@extends('layouts.app')

@section('page_title', 'Broadcast Schedule & Kalender Tayang per Jam')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #475569; margin-bottom: 8px; }
.excel-filter-grid { display: grid; grid-template-columns: 1.1fr 1.8fr 1.1fr auto; gap: 10px; align-items: end; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px dashed #cbd5e1; }
.excel-add-grid { display: grid; grid-template-columns: 1.3fr 1.3fr 1.5fr 1fr 0.85fr 0.85fr 0.8fr 0.8fr auto; gap: 8px; align-items: end; }
.excel-edit-grid { display: grid; grid-template-columns: 1.2fr 1.2fr 1.4fr 1fr 0.85fr 0.85fr 0.8fr 0.8fr auto; gap: 6px; align-items: center; }
@media (max-width: 1200px) {
    .excel-add-grid, .excel-edit-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 900px) {
    .excel-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .excel-filter-grid, .excel-add-grid, .excel-edit-grid { grid-template-columns: 1fr; }
}
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-input-sm { height: 30px; padding: 4px 6px; font-size: 12px; }
.excel-check-wrap { display: flex; align-items: center; gap: 6px; height: 34px; font-size: 13px; font-weight: 600; color: #334155; white-space: nowrap; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-sm { height: 30px; padding: 0 10px; font-size: 12px; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
.excel-btn-secondary { background: #475569; color: #fff; border-color: #334155; }
.excel-btn-secondary:hover { background: #334155; }
.excel-btn-success { background: #15803d; color: #fff; border-color: #166534; }
.excel-btn-success:hover { background: #166534; }
.excel-btn-warning { background: #fef08a; color: #854d0e; border-color: #eab308; }
.excel-btn-warning:hover { background: #fde047; }
.excel-btn-danger { background: #fff; color: #b91c1c; border-color: #fca5a5; }
.excel-btn-danger:hover { background: #fee2e2; }
.excel-hour-block { margin-bottom: 14px; border: 1px solid #cbd5e1; border-radius: 4px; overflow: hidden; background: #fff; }
.excel-hour-header { padding: 7px 10px; background: #f1f5f9; font-weight: 700; font-size: 13px; color: #0f172a; border-bottom: 1px solid #cbd5e1; }
.excel-table-wrap { width: 100%; overflow-x: auto; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.excel-edit-row td { background: #f1f5f9; }
.num-col { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Broadcast Schedule &amp; Kalender Tayang per Jam</h1>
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

<div class="excel-section-label">Filter Jadwal Tayang</div>
<form method="GET" action="{{ route('broadcast-schedules.index') }}" class="excel-filter-grid">
    <div class="excel-field">
        <label for="filter_date">Tanggal Tayang</label>
        <input id="filter_date" type="date" name="date" class="excel-input" value="{{ $date }}">
    </div>
    <div class="excel-field">
        <label for="filter_channel">Channel TV</label>
        <select id="filter_channel" name="tv_channel_id" class="excel-input">
            <option value="">Semua Channel TV</option>
            @foreach($channels as $ch)
                <option value="{{ $ch->id }}" {{ (string) $channelId === (string) $ch->id ? 'selected' : '' }}>
                    {{ $ch->code }} - {{ $ch->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label class="excel-check-wrap" for="filter_after_21">
            <input id="filter_after_21" type="checkbox" name="after_21" value="1" {{ $after21 ? 'checked' : '' }}>
            <span>Slot Jam &gt;= 21:00</span>
        </label>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-secondary">Filter</button>
    </div>
</form>

<div class="excel-section-label">Tambah Jadwal Siaran Baru</div>
<form method="POST" action="{{ route('broadcast-schedules.store') }}" class="excel-add-grid">
    @csrf
    <div class="excel-field">
        <label for="add_channel">Channel TV</label>
        <select id="add_channel" name="tv_channel_id" class="excel-input" required>
            <option value="">Pilih Channel TV</option>
            @foreach($channels as $ch)
                <option value="{{ $ch->id }}">{{ $ch->code }} - {{ $ch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="add_product">Produk (Opsional)</label>
        <select id="add_product" name="product_id" class="excel-input">
            <option value="">Produk (Opsional)</option>
            @foreach($products as $prod)
                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="excel-field">
        <label for="add_title">Judul Program / Slot</label>
        <input id="add_title" type="text" name="program_title" class="excel-input" placeholder="Judul Program / Slot">
    </div>
    <div class="excel-field">
        <label for="add_date">Tanggal</label>
        <input id="add_date" type="date" name="broadcast_date" class="excel-input" value="{{ $date }}" required>
    </div>
    <div class="excel-field">
        <label for="add_start">Mulai</label>
        <input id="add_start" type="time" name="start_time" class="excel-input" value="21:00" required>
    </div>
    <div class="excel-field">
        <label for="add_end">Selesai</label>
        <input id="add_end" type="time" name="end_time" class="excel-input" value="22:00" required>
    </div>
    <div class="excel-field">
        <label for="add_impressions">Impresi</label>
        <input id="add_impressions" type="number" min="0" name="impressions" class="excel-input num-col" placeholder="Impresi" value="0">
    </div>
    <div class="excel-field">
        <label for="add_clicks">Klik</label>
        <input id="add_clicks" type="number" min="0" name="clicks" class="excel-input num-col" placeholder="Klik" value="0">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn excel-btn-primary">Tambah Jadwal</button>
    </div>
</form>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Kalender Tayang per Jam ({{ $date }})</h2>
</div>

@forelse($calendarByHour as $hour => $items)
    <div class="excel-hour-block">
        <div class="excel-hour-header">Jam Slot: {{ $hour }}</div>
        <div class="excel-table-wrap">
            <table class="excel-table">
                <thead>
                    <tr>
                        <th style="width:45px;">No</th>
                        <th>Waktu</th>
                        <th>Channel TV</th>
                        <th>Program / Produk</th>
                        <th class="num-col">Impresi</th>
                        <th class="num-col">Klik</th>
                        <th class="num-col">CTR (%)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $schedule)
                        <tr>
                            <td class="num-col">{{ $idx + 1 }}</td>
                            <td style="white-space:nowrap;">{{ substr((string) $schedule->start_time, 0, 5) }} - {{ substr((string) $schedule->end_time, 0, 5) }}</td>
                            <td>{{ $schedule->channel?->code }} - {{ $schedule->channel?->name }}</td>
                            <td>{{ $schedule->program_title ?: ($schedule->product?->name ?? '-') }}</td>
                            <td class="num-col">{{ number_format((int) $schedule->impressions) }}</td>
                            <td class="num-col">{{ number_format((int) $schedule->clicks) }}</td>
                            <td class="num-col"><strong>{{ number_format($schedule->ctr_percentage, 2) }}%</strong></td>
                            <td style="white-space:nowrap;">
                                <button type="button" class="excel-btn excel-btn-sm excel-btn-warning" onclick="toggleEditRow('editSch{{ $schedule->id }}')">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('broadcast-schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')" style="display:inline;margin-left:4px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="excel-btn excel-btn-sm excel-btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <tr id="editSch{{ $schedule->id }}" class="excel-edit-row" style="display: none;">
                            <td colspan="8">
                                <form method="POST" action="{{ route('broadcast-schedules.update', $schedule) }}" class="excel-edit-grid">
                                    @csrf
                                    @method('PUT')
                                    <select name="tv_channel_id" class="excel-input excel-input-sm" required>
                                        @foreach($channels as $ch)
                                            <option value="{{ $ch->id }}" @selected((string) $schedule->tv_channel_id === (string) $ch->id)>
                                                {{ $ch->code }} - {{ $ch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="product_id" class="excel-input excel-input-sm">
                                        <option value="">Produk (Opsional)</option>
                                        @foreach($products as $prod)
                                            <option value="{{ $prod->id }}" @selected((string) $schedule->product_id === (string) $prod->id)>
                                                {{ $prod->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="program_title" class="excel-input excel-input-sm" value="{{ $schedule->program_title }}" placeholder="Judul Program / Slot">
                                    <input type="date" name="broadcast_date" class="excel-input excel-input-sm" value="{{ \Illuminate\Support\Carbon::parse($schedule->broadcast_date)->format('Y-m-d') }}" required>
                                    <input type="time" name="start_time" class="excel-input excel-input-sm" value="{{ substr((string) $schedule->start_time, 0, 5) }}" required>
                                    <input type="time" name="end_time" class="excel-input excel-input-sm" value="{{ substr((string) $schedule->end_time, 0, 5) }}" required>
                                    <input type="number" min="0" name="impressions" class="excel-input excel-input-sm num-col" value="{{ (int) $schedule->impressions }}">
                                    <input type="number" min="0" name="clicks" class="excel-input excel-input-sm num-col" value="{{ (int) $schedule->clicks }}">
                                    <div style="display:flex;gap:6px;">
                                        <button type="submit" class="excel-btn excel-btn-sm excel-btn-success">Simpan</button>
                                        <button type="button" class="excel-btn excel-btn-sm excel-btn-secondary" onclick="toggleEditRow('editSch{{ $schedule->id }}')">Batal</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <p style="color:#64748b;margin:0;">Tidak ada jadwal siaran pada filter yang dipilih.</p>
@endforelse
</div>

<script>
function toggleEditRow(id) {
    const row = document.getElementById(id);
    if (!row) return;
    row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
}
</script>
@endsection
