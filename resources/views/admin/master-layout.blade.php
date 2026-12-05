{{-- Kerangka bersama halaman master data ETHES GATE. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ETHES GATE</title>
    <style>
        /* Gaya dasar halaman master data ETHES GATE. */
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f5; color: #26352e; }
        .sidebar { width: 245px; min-height: 100vh; position: fixed; inset: 0 auto 0 0; padding: 28px 18px; background: #1f4d3a; color: #fff; }
        .admin-sidebar { max-height: 100vh; overflow-y: auto; }
        .brand { margin-bottom: 8px; font-size: 25px; font-weight: bold; letter-spacing: 2px; }
        .brand-subtitle { margin-bottom: 34px; color: #d4af37; font-size: 11px; }
        .menu-title { margin: 22px 10px 10px; color: #b9c9bf; font-size: 11px; text-transform: uppercase; }
        .menu a { display: block; margin-bottom: 5px; padding: 12px 14px; border-radius: 7px; color: #e8f0eb; font-size: 14px; text-decoration: none; }
        .menu a:hover, .menu a.active { background: #32664f; color: #fff; }
        .main { margin-left: 245px; padding: 35px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 28px; }
        .topbar h1 { margin: 0; color: #1f4d3a; font-size: 25px; }
        .topbar p { margin: 7px 0 0; color: #7b8981; font-size: 13px; }
        .user-info { color: #52645a; font-size: 13px; }
        .content-card, .form-card { padding: 24px; border-radius: 12px; background: #fff; box-shadow: 0 3px 15px rgba(0, 0, 0, .04); }
        .card-header { display: flex; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 20px; }
        .card-header h2, .form-card h2 { margin: 0; color: #1f4d3a; font-size: 18px; }
        .form-card { max-width: 760px; }
        .form-description { margin: 8px 0 24px; color: #849087; font-size: 13px; }
        .filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        input, select, textarea { width: 100%; padding: 11px 12px; border: 1px solid #dce4de; border-radius: 7px; background: #fff; color: #26352e; font: inherit; font-size: 13px; }
        .filters input, .filters select { width: auto; min-width: 170px; }
        textarea { min-height: 110px; resize: vertical; }
        label { display: block; margin-bottom: 8px; color: #42574a; font-size: 13px; font-weight: bold; }
        .form-group { margin-bottom: 18px; }
        .form-actions, .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .form-actions { margin-top: 24px; }
        .button { display: inline-block; padding: 10px 14px; border: 0; border-radius: 7px; background: #1f4d3a; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .button:hover { background: #32664f; }
        .button-secondary { background: #edf1ee; color: #52645a; }
        .button-gold { background: #fff4d9; color: #795a12; }
        .button-danger { background: #fdeaea; color: #a83232; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f4f1; color: #42574a; text-align: left; font-size: 12px; }
        th, td { padding: 13px; border-bottom: 1px solid #edf0ed; vertical-align: middle; }
        td { font-size: 13px; }
        .table-wrap { overflow-x: auto; }
        .empty { padding: 30px; color: #87938b; text-align: center; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 20px; background: #e8f2eb; color: #1f4d3a; font-size: 11px; }
        .alert { margin-bottom: 16px; padding: 12px 15px; border-radius: 7px; font-size: 13px; }
        .success { background: #e7f5eb; color: #256b3c; }
        .error { background: #fdeaea; color: #a83232; }
        .error-text { margin-top: 6px; color: #c0392b; font-size: 12px; }
        .pagination-wrap { margin-top: 18px; }
        .pagination-wrap nav[role="navigation"] { display: flex; justify-content: space-between; gap: 10px; color: #52645a; font-size: 13px; }
        .pagination-wrap a { color: #1f4d3a; }
        .logout-form { display: none; }
        @media (max-width: 800px) {
            .sidebar { width: 190px; padding: 20px 12px; }
            .main { margin-left: 190px; padding: 20px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 560px) {
            .sidebar { width: 150px; }
            .main { margin-left: 150px; padding: 14px; }
            .sidebar .brand { font-size: 20px; }
            .content-card, .form-card { padding: 16px; }
            .filters input, .filters select { width: 100%; }
        }
    </style>
</head>
<body>
    {{-- Menu administrator digunakan bersama oleh seluruh halaman Admin. --}}
    @include('components.admin.sidebar')

    {{-- Area halaman dan pesan status. --}}
    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('page_title')</h1>
                <p>@yield('page_description')</p>
            </div>
            <div class="user-info">Administrator: <strong>{{ Auth::user()->name }}</strong></div>
        </header>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
