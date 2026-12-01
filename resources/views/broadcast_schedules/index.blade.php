@extends('layouts.app')

@section('content')
<div style="padding:20px;">
    <h2>Broadcast Schedule &amp; Kalender Tayang per Jam</h2>

    @if(session('status'))
        <div style="padding:10px;background:#dcfce7;color:#166534;border-radius:6px;margin-bottom:14px;">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:10px;background:#fee2e2;color:#991b1b;border-radius:6px;margin-bottom:14px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('broadcast-schedules.index') }}" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px;background:#f8fafc;padding:12px;border-radius:8px;">
        <input type="date" name="date" value="{{ $date }}" style="padding:7px;border:1px solid #cbd5e1;border-radius:6px;">
        <select name="tv_channel_id" style="padding:7px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">Semua Channel TV</option>
            @foreach($channels as $ch)
                <option value="{{ $ch->id }}" {{ (string) $channelId === (string) $ch->id ? 'selected' : '' }}>
                    {{ $ch->code }} - {{ $ch->name }}
                </option>
            @endforeach
        </select>
        <label style="display:flex;align-items:center;gap:6px;">
            <input type="checkbox" name="after_21" value="1" {{ $after21 ? 'checked' : '' }}> Slot Jam &gt;= 21:00
        </label>
        <button type="submit" style="padding:7px 12px;background:#1e293b;color:#fff;border:none;border-radius:6px;cursor:pointer;">Filter</button>
    </form>

    <form method="POST" action="{{ route('broadcast-schedules.store') }}" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:22px;background:#f8fafc;padding:14px;border-radius:8px;">
        @csrf
        <select name="tv_channel_id" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">Pilih Channel TV</option>
            @foreach($channels as $ch)
                <option value="{{ $ch->id }}">{{ $ch->code }} - {{ $ch->name }}</option>
            @endforeach
        </select>
        <select name="product_id" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">Produk (Opsional)</option>
            @foreach($products as $prod)
                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
            @endforeach
        </select>
        <input type="text" name="program_title" placeholder="Judul Program / Slot" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="date" name="broadcast_date" value="{{ $date }}" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="time" name="start_time" value="21:00" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="time" name="end_time" value="22:00" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="number" min="0" name="impressions" placeholder="Impresi" value="0" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;width:110px;">
        <input type="number" min="0" name="clicks" placeholder="Klik" value="0" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;width:100px;">
        <button type="submit" style="padding:8px 14px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Tambah Jadwal</button>
    </form>

    <h3>Kalender Tayang per Jam ({{ $date }})</h3>
    @forelse($calendarByHour as $hour => $items)
        <div style="margin-bottom:16px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#fff;">
            <div style="padding:8px 12px;background:#f1f5f9;font-weight:bold;">Jam Slot: {{ $hour }}</div>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc;text-align:left;">
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Waktu</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Channel TV</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Program / Produk</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Impresi</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Klik</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">CTR (%)</th>
                        <th style="padding:8px 10px;border-top:1px solid #e2e8f0;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $schedule)
                        <tr>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">{{ substr((string) $schedule->start_time, 0, 5) }} - {{ substr((string) $schedule->end_time, 0, 5) }}</td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">{{ $schedule->channel?->code }} - {{ $schedule->channel?->name }}</td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">{{ $schedule->program_title ?: ($schedule->product?->name ?? '-') }}</td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">{{ number_format((int) $schedule->impressions) }}</td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">{{ number_format((int) $schedule->clicks) }}</td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;"><strong>{{ number_format($schedule->ctr_percentage, 2) }}%</strong></td>
                            <td style="padding:8px 10px;border-top:1px solid #e2e8f0;">
                                <form method="POST" action="{{ route('broadcast-schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding:4px 8px;background:#dc2626;color:#fff;border:none;border-radius:4px;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <p style="color:#64748b;">Tidak ada jadwal siaran pada filter yang dipilih.</p>
    @endforelse
</div>
@endsection
