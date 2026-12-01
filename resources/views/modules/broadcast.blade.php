@extends('layouts.app')

@section('title', 'Modul Broadcast & Schedule')
@section('page_title', 'Modul: BROADCAST & SCHEDULE')

@section('content')
<div style="display:grid;gap:20px;">
    @if(session('status'))
        <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;">
            {{ session('status') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Total Impressions</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ number_format($totalImpressions ?? 0) }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Total Clicks</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ number_format($totalClicks ?? 0) }}</div>
        </div>
        <div style="padding:14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
            <div style="font-size:12px;color:#64748b;">Rata-rata CTR</div>
            <div style="font-size:18px;font-weight:700;margin-top:4px;">{{ $avgCtr ?? 0 }}%</div>
        </div>
    </div>

    <form method="POST" action="{{ route('modules.broadcast.store') }}" style="background:#fff;padding:16px;border:1px solid #e2e8f0;border-radius:8px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;align-items:end;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Channel TV</label>
            <select name="tv_channel_id" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                @foreach($channels ?? [] as $ch)
                    <option value="{{ $ch->id }}">{{ $ch->name }} ({{ $ch->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Judul Program</label>
            <input type="text" name="program_title" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Produk Tayang (Opsional)</label>
            <select name="product_id" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Umum --</option>
                @foreach($products ?? [] as $prod)
                    <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Tanggal Tayang</label>
            <input type="date" name="broadcast_date" value="{{ now()->toDateString() }}" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Mulai</label>
            <input type="time" name="start_time" value="21:00" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Selesai</label>
            <input type="time" name="end_time" value="22:00" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        </div>
        <div>
            <button type="submit" style="padding:9px 16px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan Jadwal</button>
        </div>
    </form>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Tanggal</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Jam</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Channel</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Program</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">CTR</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules ?? [] as $sc)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ optional($sc->broadcast_date)->format('Y-m-d') ?? $sc->broadcast_date }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ substr((string) $sc->start_time, 0, 5) }} - {{ substr((string) $sc->end_time, 0, 5) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $sc->channel?->name ?? "-" }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $sc->program_title }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $sc->ctr_percentage }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:14px;text-align:center;color:#64748b;">Belum ada jadwal siaran tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
