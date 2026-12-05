{{-- Navigasi bersama untuk seluruh halaman administrator ETHES GATE. --}}
<aside class="sidebar admin-sidebar">
    <div class="brand">ETHES GATE</div>
    <div class="brand-subtitle subtitle">CASH MANAGEMENT SYSTEM</div>
    <nav class="menu">
        <div class="menu-title">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="menu-title">Master Data</div>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Data Pengguna</a>
        <a href="{{ route('admin.divisions.index') }}" class="{{ request()->routeIs('admin.divisions.*') ? 'active' : '' }}">Data Divisi</a>
        <a href="{{ route('admin.expense-categories.index') }}" class="{{ request()->routeIs('admin.expense-categories.*') ? 'active' : '' }}">Kategori Pengeluaran</a>
        <a href="{{ route('admin.cash-accounts.index') }}" class="{{ request()->routeIs('admin.cash-accounts.*') ? 'active' : '' }}">Akun Kas &amp; Bank</a>

        <div class="menu-title">Keuangan</div>
        <a href="{{ route('admin.ledger.index') }}" class="{{ request()->routeIs('admin.ledger.*') ? 'active' : '' }}">Buku Kas</a>
        <a href="{{ route('admin.audit-trail.index') }}" class="{{ request()->routeIs('admin.audit-trail.*') ? 'active' : '' }}">Audit Trail</a>

        <div class="menu-title">Akun</div>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" class="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
    </nav>
</aside>
