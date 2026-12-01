@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page_title', 'Ganti Password Akun')

@section('content')
    <div style="max-width: 440px; background: #fff; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
        @if (session('status'))
            <div style="padding: .75rem; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 1rem;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding: .75rem; background: #fee2e2; color: #991b1b; border-radius: 6px; margin-bottom: 1rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1rem;">
                <label for="current_password" style="display:block; font-weight:600;">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required style="width:100%; padding:.55rem; margin-top:.3rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="password" style="display:block; font-weight:600;">Password Baru (min. 8 karakter)</label>
                <input type="password" id="password" name="password" required style="width:100%; padding:.55rem; margin-top:.3rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="password_confirmation" style="display:block; font-weight:600;">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required style="width:100%; padding:.55rem; margin-top:.3rem;">
            </div>

            <button type="submit" style="padding:.6rem 1.2rem; background:#1d4ed8; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                Simpan Password Baru
            </button>
        </form>
    </div>
@endsection
