@extends('layouts.app')

@section('title', 'Modul ' . ucfirst($module))
@section('page_title', 'Modul: ' . strtoupper($module))

@section('content')
<style>
.excel-panel { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
.excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
.excel-note { margin: 0; font-size: 13px; color: #334155; }
</style>

<div class="excel-panel">
<div class="excel-header">
    <h1 class="excel-title">Modul: {{ strtoupper($module) }}</h1>
</div>
<p class="excel-note">Halaman kerangka untuk modul <strong>{{ $module }}</strong> siap dikembangkan pada fase berikutnya.</p>
</div>
@endsection
