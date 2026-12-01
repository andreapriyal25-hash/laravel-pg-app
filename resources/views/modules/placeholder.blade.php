@extends('layouts.app')

@section('title', 'Modul ' . ucfirst($module))
@section('page_title', 'Modul: ' . strtoupper($module))

@section('content')
    <div style="background:#fff; padding:1.5rem; border-radius:8px; border:1px solid #e2e8f0;">
        <p>Halaman kerangka untuk modul <strong>{{ $module }}</strong> siap dikembangkan pada fase berikutnya.</p>
    </div>
@endsection
