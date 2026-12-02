@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page_title', 'Ganti Password Akun')

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; max-width: 520px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-alert-ok { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-alert-err { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 12px; border-radius: 4px; margin-bottom: 14px; font-size: 13px; }
.excel-form-grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
.excel-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.excel-input { width: 100%; height: 34px; padding: 5px 8px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; color: #0f172a; background: #fff; }
.excel-btn { height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; border: 1px solid transparent; }
.excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
.excel-btn-primary:hover { background: #1e40af; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Ganti Password Akun</h1>
</div>

@if (session('status'))
    <div class="excel-alert-ok">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="excel-alert-err">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="excel-form-grid">
    @csrf
    @method('PUT')

    <div class="excel-field">
        <label for="current_password">Password Saat Ini</label>
        <input type="password" id="current_password" name="current_password" class="excel-input" required>
    </div>

    <div class="excel-field">
        <label for="password">Password Baru (min. 8 karakter)</label>
        <input type="password" id="password" name="password" class="excel-input" required>
    </div>

    <div class="excel-field">
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="excel-input" required>
    </div>

    <div class="excel-field" style="margin-top:4px;">
        <button type="submit" class="excel-btn excel-btn-primary">Simpan Password Baru</button>
    </div>
</form>
</div>
@endsection
