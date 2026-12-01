<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'ERP Back-Office')</title>
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, sans-serif; display: flex; min-height: 100vh; background: #f8fafc; color: #0f172a; }
    .sidebar { width: 250px; flex-shrink: 0; background: #0f172a; color: #e2e8f0; padding: 1.25rem; display: flex; flex-direction: column; }
    .sidebar h2 { font-size: 1.05rem; margin: 0 0 1.25rem; color: #fff; }
    .nav-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; margin: 1rem 0 .4rem; }
    .sidebar a { display: block; padding: .55rem .75rem; color: #cbd5e1; text-decoration: none; border-radius: 6px; font-size: .92rem; margin-bottom: .2rem; }
    .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #fff; }
    .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .85rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .topbar-title { font-size: 1rem; font-weight: 600; color: #0f172a; margin: 0; }
    .topbar-actions { display: flex; align-items: center; gap: 10px; }
    .user-name { font-size: .9rem; color: #334155; font-weight: 500; }
    .content { padding: 1.5rem; flex: 1; min-width: 0; }
    .badge { background: #e0e7ff; color: #1e40af; padding: .2rem .55rem; border-radius: 999px; font-size: .78rem; font-weight: 600; }
    .btn-logout { background: #ef4444; color: #fff; border: none; padding: .4rem .8rem; border-radius: 6px; cursor: pointer; font-size: .85rem; }
    .btn-logout:hover { background: #dc2626; }
</style>
</head>
<body>
<aside class="sidebar">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <img src="{{ asset('images/sunbaru-logo.jpeg') }}" alt="Logo Sunbaru" style="width:40px;height:40px;border-radius:50%;object-fit:cover;background:#fff;flex-shrink:0;">
        <h2 style="margin:0;">Sunbaru</h2>
    </div>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*', 'categories.*') ? 'active' : '' }}">Master Data</a>
    <a href="{{ route('tv-channels.index') }}" class="{{ request()->routeIs('tv-channels.*') ? 'active' : '' }}">Channel TV</a>
    <a href="{{ route('broadcast-schedules.index') }}" class="{{ request()->routeIs('broadcast-schedules.*') ? 'active' : '' }}">Schedule</a>
    <a href="{{ route('orders.create') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Order</a>
    <a href="{{ route('modules.placeholder', 'sales') }}" class="{{ request()->is('modules/sales') ? 'active' : '' }}">Sales</a>
    <a href="{{ route('modules.placeholder', 'warehouse') }}" class="{{ request()->is('modules/warehouse') ? 'active' : '' }}">Warehouse</a>
    <a href="{{ route('modules.placeholder', 'finance') }}" class="{{ request()->is('modules/finance') ? 'active' : '' }}">Finance</a>
    <a href="{{ route('modules.placeholder', 'report-excel') }}" class="{{ request()->is('modules/report-excel') ? 'active' : '' }}">Report (Excel)</a>
    @if(auth()->check() && ((is_object(auth()->user()->role) ? (auth()->user()->role->name ?? null) : auth()->user()->role) === 'admin' || auth()->user()->role === 'admin' || (method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('admin'))))
        <a href="{{ route('modules.placeholder', 'administration') }}" class="{{ request()->is('modules/administration') ? 'active' : '' }}">Administration</a>
    @endif
</aside>

<div class="main">
    <header class="topbar">
        <h1 class="topbar-title">@yield('page_title', 'Dashboard')</h1>

        <div class="topbar-actions">
            @if(auth()->check())
                <span class="user-name">{{ auth()->user()->name ?? 'Administrator' }}</span>
            @endif

            <div style="position:relative;display:inline-block;">
                <button type="button" class="role-badge" onclick="var m=document.getElementById('rolePasswordMenu');if(m)m.style.display=(m.style.display==='block'?'none':'block');" style="background:#dbeafe;color:#1d4ed8;border:none;font-size:11px;font-weight:700;padding:4px 8px;border-radius:4px;cursor:pointer;text-transform:uppercase;">{{ strtoupper($roleName ?? (auth()->user()->role->name ?? auth()->user()->role ?? 'USER')) }}</button>
                <div id="rolePasswordMenu" style="display:none;position:absolute;right:0;top:115%;min-width:165px;background:#ffffff;border:1px solid #cbd5e1;border-radius:6px;box-shadow:0 6px 18px rgba(15,23,42,0.14);z-index:999;padding:4px 0;">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('password.edit') ? route('password.edit') : url('/password') }}" style="display:block;padding:8px 14px;color:#0f172a;text-decoration:none;font-size:13px;font-weight:500;">Ganti Password</a>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>
</div>

<script>document.addEventListener('click',function(e){var m=document.getElementById('rolePasswordMenu');if(!m)return;if(!e.target.closest('#rolePasswordMenu') && !e.target.closest('.role-badge') && !e.target.closest('[onclick*="rolePasswordMenu"]')){m.style.display='none';}});</script>
</body>
</html>
