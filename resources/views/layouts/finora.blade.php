{{-- Kerangka sederhana untuk halaman transaksi pemohon, approver, dan Finance. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ETHES GATE</title>
    <style>
        /* Gaya bersama untuk modul transaksi ETHES GATE. */
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f5; color: #26352e; font-family: Arial, sans-serif; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 235px; min-height: 100vh; padding: 26px 16px; background: #1f4d3a; color: #fff; }
        .admin-sidebar { max-height: 100vh; overflow-y: auto; }
        .brand { margin-bottom: 8px; font-size: 24px; font-weight: bold; letter-spacing: 2px; }
        .subtitle { margin-bottom: 28px; color: #d4af37; font-size: 11px; }
        .menu-title { margin: 22px 10px 9px; color: #b9c9bf; font-size: 11px; text-transform: uppercase; }
        .menu a { display: block; margin-bottom: 5px; padding: 11px 13px; border-radius: 7px; color: #e8f0eb; font-size: 14px; text-decoration: none; }
        .menu a:hover, .menu a.active { background: #32664f; color: #fff; }
        .main { margin-left: 235px; padding: 30px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        .topbar h1 { margin: 0; color: #1f4d3a; font-size: 24px; }
        .topbar p { margin: 7px 0 0; color: #7b8981; font-size: 13px; }
        .user-info { color: #52645a; font-size: 13px; }
        .card { margin-bottom: 20px; padding: 22px; border-radius: 11px; background: #fff; box-shadow: 0 3px 15px rgba(0, 0, 0, .04); }
        .card h2 { margin: 0 0 16px; color: #1f4d3a; font-size: 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .form-group { margin-bottom: 15px; }
        .form-group.full { grid-column: 1 / -1; }
        label { display: block; margin-bottom: 7px; color: #42574a; font-size: 13px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dce4de; border-radius: 7px; color: #26352e; font: inherit; font-size: 13px; }
        textarea { min-height: 100px; resize: vertical; }
        .button { display: inline-block; padding: 10px 14px; border: 0; border-radius: 7px; background: #1f4d3a; color: white; cursor: pointer; font-size: 13px; text-decoration: none; }
        .button:hover { background: #32664f; }
        .button-secondary { background: #edf1ee; color: #52645a; }
        .button-danger { background: #fdeaea; color: #a83232; }
        .button-gold { background: #fff4d9; color: #795a12; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f4f1; color: #42574a; text-align: left; font-size: 12px; }
        th, td { padding: 12px; border-bottom: 1px solid #edf0ed; vertical-align: top; }
        td { font-size: 13px; }
        .table-wrap { overflow-x: auto; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 20px; background: #e8f2eb; color: #1f4d3a; font-size: 11px; }
        .alert { margin-bottom: 16px; padding: 12px 15px; border-radius: 7px; font-size: 13px; }
        .success { background: #e7f5eb; color: #256b3c; }
        .error { background: #fdeaea; color: #a83232; }
        .error-text { margin-top: 6px; color: #c0392b; font-size: 12px; }
        .empty { padding: 25px; color: #87938b; text-align: center; }
        .history { border-left: 3px solid #d4af37; margin: 12px 0; padding: 4px 0 4px 14px; }
        .pagination-wrap { margin-top: 16px; }
        .pagination-wrap nav[role="navigation"] { display: flex; justify-content: space-between; gap: 10px; color: #52645a; font-size: 13px; }
        .pagination-wrap a { color: #1f4d3a; }
        .logout-form { display: none; }
        @media (max-width: 800px) {
            .sidebar { width: 185px; padding: 20px 11px; }
            .main { margin-left: 185px; padding: 18px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 560px) {
            .sidebar { width: 145px; }
            .main { margin-left: 145px; padding: 12px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .card { padding: 15px; }
        }
    </style>
</head>
<body>
    {{-- Sidebar administrator dibagi dengan layout khusus Admin; role lain tetap memakai menu semula. --}}
    @if (auth()->user()->role === 'admin')
        @include('components.admin.sidebar')
    @else
        <aside class="sidebar">
            <div class="brand">ETHES GATE</div>
            <div class="subtitle">CASH MANAGEMENT SYSTEM</div>
            <nav class="menu">
                <div class="menu-title">Menu</div>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @if (auth()->user()->role === 'pemohon')
                    <a class="{{ request()->routeIs('pemohon.requests.*') ? 'active' : '' }}" href="{{ route('pemohon.requests.index') }}">Pengajuan Saya</a>
                @elseif (auth()->user()->role === 'approver')
                    <a class="{{ request()->routeIs('approver.requests.*') ? 'active' : '' }}" href="{{ route('approver.requests.index') }}">Persetujuan</a>
                @elseif (auth()->user()->role === 'finance')
                    <a class="{{ request()->routeIs('finance.payments.*') ? 'active' : '' }}" href="{{ route('finance.payments.index') }}">Pembayaran</a>
                    <a class="{{ request()->routeIs('finance.receipts.*') ? 'active' : '' }}" href="{{ route('finance.receipts.index') }}">Kas Masuk</a>
                    <a class="{{ request()->routeIs('finance.transfers.*') ? 'active' : '' }}" href="{{ route('finance.transfers.index') }}">Transfer</a>
                    <a class="{{ request()->routeIs('finance.ledger.*') ? 'active' : '' }}" href="{{ route('finance.ledger.index') }}">Cash Ledger</a>
                @endif
                <div class="menu-title">Akun</div>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" class="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
            </nav>
        </aside>
    @endif

    {{-- Konten halaman dan pesan proses. --}}
    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('page_title')</h1>
                <p>@yield('page_description')</p>
            </div>
            <div class="user-info">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
        </header>
        @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert error">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert error">
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
