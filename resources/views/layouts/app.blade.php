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
        .sidebar { width: 250px; background: #0f172a; color: #e2e8f0; padding: 1.25rem; display: flex; flex-direction: column; }
        .sidebar h2 { font-size: 1.05rem; margin: 0 0 1.25rem; color: #fff; }
        .nav-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; margin: 1rem 0 .4rem; }
        .sidebar a { display: block; padding: .55rem .75rem; color: #cbd5e1; text-decoration: none; border-radius: 6px; font-size: .92rem; margin-bottom: .2rem; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #fff; }
        .main { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .85rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .content { padding: 1.5rem; flex: 1; }
        .badge { background: #e0e7ff; color: #1e40af; padding: .2rem .55rem; border-radius: 999px; font-size: .78rem; font-weight: 600; }
        .btn-logout { background: #ef4444; color: #fff; border: none; padding: .4rem .8rem; border-radius: 6px; cursor: pointer; font-size: .85rem; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>Back-Office ERP</h2>

        <div class="nav-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="nav-label">7 Modul Sistem</div>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('modules.placeholder', 'core-auth') }}">1. Core &amp; Auth (User/Role)</a>
        @endif
        <a href="{{ route('modules.placeholder', 'catalog') }}">2. Catalog &amp; Merchandising</a>
        <a href="{{ route('modules.placeholder', 'broadcast') }}">3. TV Broadcast Schedule</a>
        <a href="{{ route('orders.create') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">4. Order &amp; Payment</a>
        <a href="{{ route('modules.placeholder', 'installment') }}">5. Installment Receivables</a>
        <a href="{{ route('modules.placeholder', 'fulfillment') }}">6. Logistics Fulfillment</a>
        <a href="{{ route('modules.placeholder', 'reporting') }}">7. Reporting &amp; Analytics</a>

        <div class="nav-label">Akun</div>
        <a href="{{ route('password.edit') }}" class="{{ request()->routeIs('password.*') ? 'active' : '' }}">Ganti Password</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <div><strong>@yield('page_title', 'Dashboard')</strong></div>
            <div style="display:flex; align-items:center; gap:.75rem;">
                <span>{{ auth()->user()->name }}</span>
                <span class="badge">{{ strtoupper(auth()->user()->role) }}</span>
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
</body>
</html>
