@extends('layouts.app')

@section('content')
<div style="padding:20px;">
    <h2>Master Data Channel TV</h2>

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

    <form method="POST" action="{{ route('tv-channels.store') }}" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;background:#f8fafc;padding:14px;border-radius:8px;">
        @csrf
        <input type="text" name="code" placeholder="Kode (cth: SBTV)" value="{{ old('code') }}" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="text" name="name" placeholder="Nama Channel TV" value="{{ old('name') }}" required style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;min-width:200px;">
        <input type="number" step="0.01" min="0" max="100" name="commission_rate" placeholder="Komisi (%)" value="{{ old('commission_rate', 0) }}" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;width:130px;">
        <label style="display:flex;align-items:center;gap:6px;">
            <input type="checkbox" name="is_active" value="1" checked> Aktif
        </label>
        <button type="submit" style="padding:8px 14px;background:#0f172a;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan Channel</button>
    </form>

    <table style="width:100%;border-collapse:collapse;background:#fff;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th style="padding:10px;border:1px solid #e2e8f0;">Kode</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Nama Channel</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Komisi (%)</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Slot Tayang</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Impresi</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Klik</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">CTR (%)</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Status</th>
                <th style="padding:10px;border:1px solid #e2e8f0;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($channels as $channel)
                <tr>
                    <td style="padding:10px;border:1px solid #e2e8f0;"><strong>{{ $channel->code }}</strong></td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $channel->name }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ number_format((float) $channel->commission_rate, 2) }}%</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $channel->schedules_count }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ number_format((int) ($channel->schedules_sum_impressions ?? 0)) }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ number_format((int) ($channel->schedules_sum_clicks ?? 0)) }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;"><strong>{{ number_format($channel->ctr_percentage, 2) }}%</strong></td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">{{ $channel->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td style="padding:10px;border:1px solid #e2e8f0;">
                        <form method="POST" action="{{ route('tv-channels.destroy', $channel) }}" onsubmit="return confirm('Hapus channel ini?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="padding:5px 10px;background:#dc2626;color:#fff;border:none;border-radius:4px;cursor:pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="padding:14px;text-align:center;border:1px solid #e2e8f0;color:#64748b;">Belum ada data Channel TV.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
