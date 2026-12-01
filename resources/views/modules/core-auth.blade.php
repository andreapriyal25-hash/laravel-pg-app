@extends('layouts.app')

@section('title', 'Modul Core & Auth')
@section('page_title', 'Modul: CORE / AUTH & SYSTEM')

@section('content')
<div style="display:grid;gap:20px;">
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Nama</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Email</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Role</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users ?? [] as $usr)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">#{{ $usr->id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $usr->name }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $usr->email }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $usr->role ?? "-" }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $usr->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:14px;text-align:center;color:#64748b;">Belum ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;text-align:left;">
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Log ID</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">User</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Action</th>
                    <th style="padding:10px;border-bottom:1px solid #e2e8f0;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogs ?? [] as $log)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">#{{ $log->id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->user?->name ?? ("User #" . ($log->user_id ?? "-")) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->action }}</td>
                        <td style="padding:10px;border-bottom:1px solid #e2e8f0;">{{ $log->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:14px;text-align:center;color:#64748b;">Belum ada aktivitas audit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
