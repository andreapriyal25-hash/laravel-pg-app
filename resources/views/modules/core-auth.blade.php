@extends('layouts.app')

@section('title', 'Modul Administration')
@section('page_title', 'Modul: ADMINISTRATION / USER, ROLE & AUDIT LOG')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; }
.excel-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.excel-table th { background: #e2e8f0; color: #0f172a; font-weight: 700; text-align: left; padding: 8px 10px; border: 1px solid #cbd5e1; white-space: nowrap; }
.excel-table td { padding: 7px 10px; border: 1px solid #cbd5e1; vertical-align: middle; color: #0f172a; }
.excel-table tbody tr:nth-child(even) { background: #f8fafc; }
.excel-table tbody tr:hover { background: #eff6ff; }
.status-pill { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; margin-right: 4px; margin-bottom: 2px; }
.excel-form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; align-items: end; margin-bottom: 14px; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input, .excel-select { width: 100%; box-sizing: border-box; height: 34px; padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid #1e40af; background: #1d4ed8; color: #fff; }
.excel-btn:hover { background: #1e40af; }
.excel-btn-sm { height: 28px; padding: 0 10px; font-size: 12px; }
.excel-check-group { display: flex; flex-wrap: wrap; gap: 8px; }
.excel-check-item { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; color: #0f172a; }
.excel-alert { padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; background: #eff6ff; border: 1px solid #93c5fd; color: #1e3a8a; }
.excel-error { padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
</style>

@if(session('status'))
<div class="excel-alert">{{ session('status') }}</div>
@endif

@if($errors->any())
<div class="excel-error">
    @foreach($errors->all() as $err)
        <div>{{ $err }}</div>
    @endforeach
</div>
@endif

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Manajemen User &amp; UserRole</h1>
</div>

<form method="POST" action="{{ route('modules.administration.users.store') }}" class="excel-form-grid">
    @csrf
    <div class="excel-field">
        <label for="new_user_name">Nama Pengguna</label>
        <input id="new_user_name" type="text" name="name" value="{{ old('name') }}" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="new_user_email">Email</label>
        <input id="new_user_email" type="email" name="email" value="{{ old('email') }}" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label for="new_user_password">Password</label>
        <input id="new_user_password" type="password" name="password" class="excel-input" required>
    </div>
    <div class="excel-field">
        <label>Role (UserRole)</label>
        <div class="excel-check-group">
            @foreach($roles ?? [] as $r)
                <label class="excel-check-item">
                    <input type="checkbox" name="role_ids[]" value="{{ $r->id }}" {{ in_array($r->id, old('role_ids', [])) ? 'checked' : '' }}>
                    <span>{{ $r->name }}</span>
                </label>
            @endforeach
        </div>
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Simpan User</button>
    </div>
</form>

<div class="excel-table-wrap">
    <table class="excel-table">
        <thead>
            <tr>
                <th style="width:70px;">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role Aktif (UserRole)</th>
                <th>Atur Role</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users ?? [] as $usr)
                @php
                    $assignedIds = $usr->roles->pluck('id')->all();
                    if (empty($assignedIds) && $usr->role) {
                        $fallbackRole = ($roles ?? collect())->firstWhere('name', $usr->role);
                        if ($fallbackRole) {
                            $assignedIds = [$fallbackRole->id];
                        }
                    }
                @endphp
                <tr>
                    <td>#{{ $usr->id }}</td>
                    <td>{{ $usr->name }}</td>
                    <td>{{ $usr->email }}</td>
                    <td>
                        @forelse($usr->roles as $ur)
                            <span class="status-pill">{{ $ur->name }}</span>
                        @empty
                            <span class="status-pill">{{ $usr->role ?? '-' }}</span>
                        @endforelse
                    </td>
                    <td>
                        <form method="POST" action="{{ route('modules.administration.users.roles.update', $usr) }}" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                            @csrf
                            @method('PUT')
                            @foreach($roles ?? [] as $r)
                                <label class="excel-check-item">
                                    <input type="checkbox" name="role_ids[]" value="{{ $r->id }}" {{ in_array($r->id, $assignedIds) ? 'checked' : '' }}>
                                    <span>{{ $r->name }}</span>
                                </label>
                            @endforeach
                            <button type="submit" class="excel-btn excel-btn-sm">Update</button>
                        </form>
                    </td>
                    <td style="white-space:nowrap;">{{ $usr->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:14px;color:#64748b;">Belum ada data pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Manajemen Role &amp; Hak Akses Per Modul / Aksi</h2>
    <form method="GET" action="{{ route('modules.administration.index') }}" style="display:flex;align-items:center;gap:8px;">
        <label for="filter_role_id" style="font-size:12px;font-weight:600;color:#334155;">Pilih Role:</label>
        <select id="filter_role_id" name="role_id" class="excel-select" style="width:auto;" onchange="this.form.submit()">
            @foreach($roles ?? [] as $r)
                <option value="{{ $r->id }}" {{ ($selectedRole?->id === $r->id) ? 'selected' : '' }}>{{ $r->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<form method="POST" action="{{ route('modules.administration.roles.store') }}" class="excel-form-grid">
    @csrf
    <div class="excel-field">
        <label for="new_role_name">Nama Role Baru</label>
        <input id="new_role_name" type="text" name="name" value="{{ old('name') }}" placeholder="contoh: supervisor" class="excel-input" required>
    </div>
    <div class="excel-field" style="grid-column: span 2;">
        <label for="new_role_desc">Keterangan Role</label>
        <input id="new_role_desc" type="text" name="description" value="{{ old('description') }}" class="excel-input">
    </div>
    <div class="excel-field">
        <button type="submit" class="excel-btn">Tambah Role</button>
    </div>
</form>

@if($selectedRole ?? null)
    <form method="POST" action="{{ route('modules.administration.permissions.update', $selectedRole) }}">
        @csrf
        @method('PUT')
        <div class="excel-table-wrap">
            <table class="excel-table">
                <thead>
                    <tr>
                        <th>Modul</th>
                        <th style="width:90px;">View</th>
                        <th style="width:90px;">Create</th>
                        <th style="width:90px;">Update</th>
                        <th style="width:90px;">Delete</th>
                        <th style="width:90px;">Export</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($modules ?? [] as $mKey => $mLabel)
                        @php $p = ($rolePermissionsMap ?? [])[$mKey] ?? null; @endphp
                        <tr>
                            <td><strong>{{ $mLabel }}</strong> <span style="color:#64748b;font-size:11px;">({{ $mKey }})</span></td>
                            <td><input type="checkbox" name="permissions[{{ $mKey }}][view]" value="1" {{ ($p?->can_view ?? false) ? 'checked' : '' }}></td>
                            <td><input type="checkbox" name="permissions[{{ $mKey }}][create]" value="1" {{ ($p?->can_create ?? false) ? 'checked' : '' }}></td>
                            <td><input type="checkbox" name="permissions[{{ $mKey }}][update]" value="1" {{ ($p?->can_update ?? false) ? 'checked' : '' }}></td>
                            <td><input type="checkbox" name="permissions[{{ $mKey }}][delete]" value="1" {{ ($p?->can_delete ?? false) ? 'checked' : '' }}></td>
                            <td><input type="checkbox" name="permissions[{{ $mKey }}][export]" value="1" {{ ($p?->can_export ?? false) ? 'checked' : '' }}></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">
            <button type="submit" class="excel-btn">Simpan Hak Akses ({{ $selectedRole->name }})</button>
        </div>
    </form>
@endif
</div>

<div class="excel-panel">
<div class="excel-header">
    <h2 class="excel-title" style="font-size:16px;">Log Aktivitas Audit Terbaru</h2>
    <form method="GET" action="{{ route('modules.administration.index') }}" style="display:flex;align-items:center;gap:8px;">
        @if($selectedRole ?? null)
            <input type="hidden" name="role_id" value="{{ $selectedRole->id }}">
        @endif
        <input type="text" name="action_filter" value="{{ $logActionFilter ?? '' }}" placeholder="Filter action..." class="excel-input" style="width:180px;">
        <button type="submit" class="excel-btn excel-btn-sm">Filter</button>
    </form>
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
