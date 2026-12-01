@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')

@section('content')
    <div style="background:#fff; padding:1.5rem; border-radius:8px; border:1px solid #e2e8f0;">
        <h3 style="margin-top:0;">Selamat datang, {{ auth()->user()->name }}</h3>
        <p>Role aktif Anda: <strong>{{ auth()->user()->role }}</strong>. Gunakan navigasi di sisi kiri untuk mengakses ke-7 modul aplikasi.</p>
    </div>
@endsection
