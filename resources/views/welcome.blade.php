<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name', 'Sunbaru ERP') }}</title>
<style>
    body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 16px; }
    .excel-panel { width: 100%; max-width: 540px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 20px; }
    .excel-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
    .excel-title { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
    .excel-note { margin: 0 0 16px; font-size: 13px; color: #334155; line-height: 1.5; }
    .excel-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .excel-btn { display: inline-flex; align-items: center; height: 34px; padding: 0 14px; border-radius: 4px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid transparent; }
    .excel-btn-primary { background: #1d4ed8; color: #fff; border-color: #1e40af; }
    .excel-btn-primary:hover { background: #1e40af; }
    .excel-btn-secondary { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
    .excel-btn-secondary:hover { background: #e2e8f0; }
</style>
</head>
<body>
<div class="excel-panel">
    <div class="excel-header">
        <h1 class="excel-title">{{ config('app.name', 'Sunbaru ERP') }}</h1>
    </div>
    <p class="excel-note">Aplikasi ERP &amp; TV Commerce berjalan normal. Silakan buka dashboard atau halaman masuk untuk mengelola data operasional.</p>
    <div class="excel-actions">
        @auth
            <a href="{{ url('/dashboard') }}" class="excel-btn excel-btn-primary">Buka Dashboard</a>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="excel-btn excel-btn-primary">Masuk</a>
            @endif
            <a href="{{ url('/dashboard') }}" class="excel-btn excel-btn-secondary">Dashboard</a>
        @endauth
    </div>
</div>
</body>
</html>
