@extends('layouts.app')

@section('title', 'Modul Core & Auth')
@section('page_title', 'Modul: CORE / AUTH & SYSTEM')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Daftar Pengguna Sistem</h1>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users ?? [] as $usr)
                <tr>
                    <td>#{{ $usr->id }}</td>
                    <td>{{ $usr->name }}</td>
                    <td>{{ $usr->email }}</td>
                    <td>
                        <span class="status-pill">{{ $usr->role ?? "-" }}</span>
                    </td>
                    <td style="white-space:nowrap;">{{ $usr->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:14px;color:#64748b;">Belum ada data pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Log Aktivitas Audit Terbaru</h2>
</div>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:80px;">Log ID</th>
                <th>User</th>
                <th>Action</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentLogs ?? [] as $log)
                <tr>
                    <td>#{{ $log->id }}</td>
                    <td>{{ $log->user?->name ?? ("User #" . ($log->user_id ?? "-")) }}</td>
                    <td><strong>{{ $log->action }}</strong></td>
                    <td style="white-space:nowrap;">{{ $log->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:14px;color:#64748b;">Belum ada aktivitas audit.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
