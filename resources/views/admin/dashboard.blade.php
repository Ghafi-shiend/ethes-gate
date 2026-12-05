{{-- Menampilkan ringkasan keuangan Admin yang bersumber dari database. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ETHES GATE</title>
    <style>
        /* Gaya dashboard Admin yang responsif dan mengikuti warna ETHES GATE. */
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f5; color: #26352e; font-family: Arial, sans-serif; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 238px; min-height: 100vh; padding: 26px 16px; background: #1f4d3a; color: #fff; }
        .admin-sidebar { max-height: 100vh; overflow-y: auto; }
        .brand { margin-bottom: 7px; font-size: 24px; font-weight: bold; letter-spacing: 2px; }
        .brand-subtitle { margin-bottom: 30px; color: #d4af37; font-size: 11px; }
        .menu-title { margin: 22px 10px 9px; color: #b9c9bf; font-size: 11px; text-transform: uppercase; }
        .menu a { display: block; margin-bottom: 5px; padding: 11px 13px; border-radius: 7px; color: #e8f0eb; font-size: 14px; text-decoration: none; }
        .menu a:hover, .menu a.active { background: #32664f; color: #fff; }
        .main { margin-left: 238px; padding: 30px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 22px; }
        .topbar h1 { margin: 0; color: #1f4d3a; font-size: 25px; }
        .topbar p { margin: 7px 0 0; color: #7b8981; font-size: 13px; }
        .user-info { color: #52645a; font-size: 13px; }
        .welcome { margin-bottom: 20px; padding: 23px 25px; border-radius: 12px; background: #1f4d3a; color: #fff; }
        .welcome h2 { margin: 0 0 7px; font-size: 20px; }
        .welcome p { margin: 0; color: #dce8df; font-size: 13px; line-height: 1.6; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card, .panel { border-radius: 11px; background: #fff; box-shadow: 0 3px 15px rgba(0, 0, 0, .04); }
        .stat-card { min-height: 118px; padding: 19px; border-top: 3px solid #d4af37; }
        .stat-card p { margin: 0 0 13px; color: #7b8981; font-size: 12px; }
        .stat-card h3 { margin: 0; color: #1f4d3a; font-size: 22px; overflow-wrap: anywhere; }
        .stat-card small { display: block; margin-top: 7px; color: #849087; font-size: 11px; }
        .section-heading { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 25px 0 12px; }
        .section-heading h2, .panel h2 { margin: 0; color: #1f4d3a; font-size: 17px; }
        .section-heading p { margin: 0; color: #7b8981; font-size: 12px; }
        .account-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px; }
        .account-card { padding: 17px; border: 1px solid #e8eeea; border-radius: 10px; background: #fff; }
        .account-top { display: flex; justify-content: space-between; gap: 10px; color: #52645a; font-size: 12px; }
        .account-card h3 { margin: 14px 0 5px; color: #1f4d3a; font-size: 19px; overflow-wrap: anywhere; }
        .account-card p { margin: 0; color: #849087; font-size: 12px; }
        .badge { display: inline-block; padding: 5px 8px; border-radius: 20px; background: #e8f2eb; color: #1f4d3a; font-size: 10px; }
        .summary-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
        .summary-item { padding: 16px; border-radius: 9px; background: #f7f9f7; }
        .summary-item span { display: block; margin-bottom: 8px; color: #7b8981; font-size: 11px; }
        .summary-item strong { color: #1f4d3a; font-size: 16px; overflow-wrap: anywhere; }
        .columns { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(280px, .75fr); gap: 16px; margin-top: 20px; }
        .panel { min-width: 0; padding: 20px; }
        .panel h2 { margin-bottom: 15px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 9px; border-bottom: 1px solid #edf0ed; text-align: left; vertical-align: top; }
        th { background: #f7f9f7; color: #52645a; font-size: 11px; }
        td { color: #42574a; font-size: 12px; }
        .amount-credit { color: #267445; font-weight: bold; white-space: nowrap; }
        .amount-debit { color: #a83232; font-weight: bold; white-space: nowrap; }
        .activity-list { display: grid; gap: 12px; }
        .activity-item { padding: 12px; border-left: 3px solid #d4af37; border-radius: 5px; background: #f7f9f7; }
        .activity-item strong { display: block; margin-bottom: 4px; color: #1f4d3a; font-size: 12px; }
        .activity-item p, .activity-item small { margin: 0; color: #7b8981; font-size: 11px; line-height: 1.5; }
        .empty { padding: 20px; color: #849087; text-align: center; font-size: 12px; }
        .logout-form { display: none; }
        @media (max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .account-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .columns { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .sidebar { position: static; width: 100%; min-height: auto; padding: 18px; }
            .brand-subtitle { margin-bottom: 14px; }
            .menu { display: flex; flex-wrap: wrap; gap: 4px; }
            .menu-title { flex-basis: 100%; margin: 12px 4px 4px; }
            .menu a { padding: 9px 10px; }
            .main { margin-left: 0; padding: 18px 14px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 480px) {
            .stats, .account-grid, .summary-grid { grid-template-columns: 1fr; }
            .stat-card { min-height: auto; }
            .panel { padding: 15px; }
        }
    </style>
</head>
<body>
    {{-- Navigasi Admin menggunakan komponen yang sama dengan halaman lainnya. --}}
    @include('components.admin.sidebar')

    {{-- Konten dashboard menampilkan ringkasan dan aktivitas aktual. --}}
    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Posisi keuangan dan aktivitas ETHES GATE.</p>
            </div>
            <div class="user-info">Administrator: <strong>{{ Auth::user()->name }}</strong></div>
        </header>

        <section class="welcome">
            <h2>Selamat datang, {{ Auth::user()->name }}.</h2>
            <p>Pantau likuiditas, pengajuan, serta transaksi kas dan bank perusahaan dari satu halaman.</p>
        </section>

        <section class="stats">
            <article class="stat-card">
                <p>Total Likuiditas</p>
                <h3>Rp{{ number_format((float) $totalSaldo, 2, ',', '.') }}</h3>
                <small>Saldo aktual seluruh akun kas dan bank</small>
            </article>
            <article class="stat-card">
                <p>Saldo Kas Operasional</p>
                <h3>Rp{{ number_format((float) $saldoKas, 2, ',', '.') }}</h3>
                <small>Saldo seluruh akun bertipe kas</small>
            </article>
            <article class="stat-card">
                <p>Saldo Bank</p>
                <h3>Rp{{ number_format((float) $saldoBank, 2, ',', '.') }}</h3>
                <small>Saldo seluruh akun bertipe bank</small>
            </article>
            <article class="stat-card">
                <p>Total Pengajuan</p>
                <h3>{{ number_format($totalPengajuan, 0, ',', '.') }}</h3>
                <small>Seluruh pengajuan yang tercatat</small>
            </article>
            <article class="stat-card">
                <p>Menunggu Persetujuan</p>
                <h3>{{ number_format($menungguPersetujuan, 0, ',', '.') }}</h3>
                <small>Pengajuan dengan status menunggu</small>
            </article>
            <article class="stat-card">
                <p>Total Transaksi</p>
                <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                <small>Pembayaran, penerimaan, dan transfer</small>
            </article>
        </section>

        <div class="section-heading">
            <h2>Posisi Saldo Akun</h2>
            <p>Saldo awal ditambah kredit dan dikurangi debit ledger.</p>
        </div>
        <section class="account-grid">
            @forelse ($accounts as $account)
                <article class="account-card">
                    <div class="account-top">
                        <span>{{ $account->name }}</span>
                        <span class="badge">{{ $account->account_type === 'kas' ? 'Kas' : 'Bank' }}</span>
                    </div>
                    <h3>Rp{{ number_format((float) $account->current_balance, 2, ',', '.') }}</h3>
                    <p>{{ $account->is_active ? 'Aktif' : 'Tidak aktif' }}@if ($account->account_number) · {{ $account->account_number }}@endif</p>
                </article>
            @empty
                <div class="panel empty">Belum ada akun kas atau bank.</div>
            @endforelse
        </section>

        <div class="section-heading">
            <h2>Ringkasan Transaksi</h2>
            <p>Periode bulan berjalan</p>
        </div>
        <section class="summary-grid">
            <div class="summary-item">
                <span>Pembayaran Aktif Bulan Ini</span>
                <strong>Rp{{ number_format((float) $pembayaranAktifBulanIni, 2, ',', '.') }}</strong>
                <small>{{ number_format($jumlahPembayaranAktifBulanIni, 0, ',', '.') }} pembayaran aktif</small>
            </div>
            <div class="summary-item">
                <span>Pembatalan Pembayaran Bulan Ini</span>
                <strong>{{ number_format($jumlahPembatalanBulanIni, 0, ',', '.') }} pembatalan</strong>
                <small>Nominal Rp{{ number_format((float) $nominalPembatalanBulanIni, 2, ',', '.') }}</small>
            </div>
            <div class="summary-item">
                <span>Pengeluaran Bersih Bulan Ini</span>
                <strong>Rp{{ number_format((float) $pengeluaranBersihBulanIni, 2, ',', '.') }}</strong>
                <small>Tidak memasukkan pembayaran yang dibatalkan</small>
            </div>
            <div class="summary-item">
                <span>Total Penerimaan</span>
                <strong>Rp{{ number_format((float) $penerimaanBulanIni, 2, ',', '.') }}</strong>
            </div>
            <div class="summary-item">
                <span>Transfer Bulan Ini</span>
                <strong>{{ number_format($jumlahTransferBulanIni, 0, ',', '.') }} transaksi</strong>
                <small>Nilai Rp{{ number_format((float) $nilaiTransferBulanIni, 2, ',', '.') }}</small>
            </div>
        </section>

        <section class="columns">
            <article class="panel">
                <h2>Monitoring Transaksi Keuangan</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Waktu</th><th>Akun</th><th>Aktivitas</th><th>Pengguna</th><th>Jumlah</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentEntries as $entry)
                                <tr>
                                    <td>{{ $entry->posted_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $entry->cashAccount->name }}</td>
                                    <td>{{ $entry->description }}</td>
                                    <td>{{ $entry->actor->name ?? 'Pengguna tidak tersedia' }}</td>
                                    <td class="{{ $entry->entry_type === 'credit' ? 'amount-credit' : 'amount-debit' }}">
                                        {{ $entry->entry_type === 'credit' ? '+' : '-' }}Rp{{ number_format((float) $entry->amount, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="empty" colspan="5">Belum ada transaksi keuangan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="panel">
                <h2>Aktivitas Pengajuan Terbaru</h2>
                <div class="activity-list">
                    @forelse ($recentHistories as $history)
                        <div class="activity-item">
                            <strong>{{ ucfirst(str_replace('_', ' ', $history->action)) }} · {{ $history->expenseRequest->title }}</strong>
                            <p>{{ $history->notes ?: 'Tidak ada catatan.' }}</p>
                            <small>{{ $history->actor->name ?? 'Pengguna tidak tersedia' }} · {{ $history->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    @empty
                        <div class="empty">Belum ada aktivitas pengajuan.</div>
                    @endforelse
                </div>
            </article>
        </section>
    </main>
</body>
</html>
