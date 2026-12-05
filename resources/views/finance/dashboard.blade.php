{{-- Menampilkan ringkasan operasional Finance dari data transaksi aktual. --}}
@extends('layouts.finora')

@section('title', 'Dashboard Finance')
@section('page_title', 'Dashboard Finance')
@section('page_description', 'Pantau saldo akun, transaksi bulan berjalan, dan pengajuan siap dibayar.')

@section('content')
    <style>
        /* Komponen dashboard Finance mengikuti tema hijau dan emas ETHES GATE. */
        .finance-hero { margin-bottom: 18px; padding: 21px; border-radius: 11px; background: #1f4d3a; color: #fff; }
        .finance-hero h2 { margin: 0 0 7px; color: #fff; font-size: 19px; }
        .finance-hero p { margin: 0; color: #dce8df; font-size: 13px; line-height: 1.5; }
        .finance-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px; margin-bottom: 19px; }
        .finance-stat { min-height: 112px; padding: 17px; border: 1px solid #edf0ed; border-top: 3px solid #d4af37; border-radius: 10px; background: #fff; box-shadow: 0 3px 15px rgba(0, 0, 0, .04); }
        .finance-stat span { display: block; margin-bottom: 11px; color: #7b8981; font-size: 12px; }
        .finance-stat strong { color: #1f4d3a; font-size: 19px; overflow-wrap: anywhere; }
        .finance-stat small { display: block; margin-top: 6px; color: #849087; font-size: 11px; }
        .payment-summary-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .payment-summary-item { padding: 16px; border-radius: 9px; background: #f7f9f7; }
        .payment-summary-item span { display: block; margin-bottom: 8px; color: #7b8981; font-size: 11px; }
        .payment-summary-item strong { color: #1f4d3a; font-size: 17px; overflow-wrap: anywhere; }
        .payment-summary-item small { display: block; margin-top: 6px; color: #849087; font-size: 11px; }
        .account-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 19px; }
        .account-card { padding: 16px; border: 1px solid #e8eeea; border-radius: 9px; background: #fff; }
        .account-name { display: flex; justify-content: space-between; gap: 8px; color: #52645a; font-size: 12px; }
        .account-name span:last-child { color: #849087; }
        .account-card strong { display: block; margin: 13px 0 4px; color: #1f4d3a; font-size: 18px; overflow-wrap: anywhere; }
        .account-card small { color: #849087; font-size: 11px; }
        .quick-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 19px; }
        .quick-actions .button { min-width: 135px; text-align: center; }
        .dashboard-table { margin-bottom: 19px; }
        .dashboard-table h2 { margin-bottom: 14px; }
        .amount-credit { color: #267445; font-weight: bold; white-space: nowrap; }
        .amount-debit { color: #a83232; font-weight: bold; white-space: nowrap; }
        .empty-row { padding: 22px; color: #87938b; text-align: center; }
        @media (max-width: 950px) {
            .finance-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .payment-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .account-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .finance-stats, .payment-summary-grid, .account-grid { grid-template-columns: 1fr; }
            .quick-actions .button { flex: 1 1 100%; }
        }
    </style>

    <section class="finance-hero">
        <h2>Ringkasan keuangan</h2>
        <p>Data saldo dihitung dari saldo awal akun dan seluruh transaksi pada cash ledger.</p>
    </section>

    <section class="finance-stats">
        <article class="finance-stat">
            <span>Total Saldo Kas dan Bank</span>
            <strong>Rp{{ number_format((float) $totalSaldo, 2, ',', '.') }}</strong>
            <small>Mencakup seluruh akun, termasuk akun tidak aktif</small>
        </article>
        <article class="finance-stat">
            <span>Pengajuan Siap Dibayar</span>
            <strong>{{ number_format($jumlahSiapDibayar, 0, ',', '.') }} pengajuan</strong>
            <small>Total Rp{{ number_format((float) $nilaiSiapDibayar, 2, ',', '.') }}</small>
        </article>
        <article class="finance-stat">
            <span>Total Penerimaan</span>
            <strong>Rp{{ number_format((float) $penerimaanBulanIni, 2, ',', '.') }}</strong>
            <small>Kas masuk pada bulan ini</small>
        </article>
        <article class="finance-stat">
            <span>Transfer Bulan Ini</span>
            <strong>{{ number_format($jumlahTransferBulanIni, 0, ',', '.') }} transaksi</strong>
            <small>Nilai Rp{{ number_format((float) $nilaiTransferBulanIni, 2, ',', '.') }}</small>
        </article>
    </section>

    <section class="card">
        <h2>Ringkasan Pembayaran Bulan Ini</h2>
        <div class="payment-summary-grid">
            <div class="payment-summary-item">
                <span>Pembayaran Aktif</span>
                <strong>Rp{{ number_format((float) $pembayaranAktifBulanIni, 2, ',', '.') }}</strong>
                <small>{{ number_format($jumlahPembayaranAktifBulanIni, 0, ',', '.') }} pembayaran aktif</small>
            </div>
            <div class="payment-summary-item">
                <span>Pembatalan Pembayaran</span>
                <strong>{{ number_format($jumlahPembatalanBulanIni, 0, ',', '.') }} pembatalan</strong>
                <small>Nominal Rp{{ number_format((float) $nominalPembatalanBulanIni, 2, ',', '.') }}</small>
            </div>
            <div class="payment-summary-item">
                <span>Pengeluaran Bersih</span>
                <strong>Rp{{ number_format((float) $pengeluaranBersihBulanIni, 2, ',', '.') }}</strong>
                <small>Tidak memasukkan pembayaran yang dibatalkan</small>
            </div>
        </div>
    </section>

    <section class="card">
        <h2>Saldo Setiap Akun</h2>
        <div class="account-grid">
            @forelse ($accounts as $account)
                <article class="account-card">
                    <div class="account-name">
                        <span>{{ $account->name }}</span>
                        <span>{{ $account->account_type === 'kas' ? 'Kas' : 'Bank' }}</span>
                    </div>
                    <strong>Rp{{ number_format((float) $account->current_balance, 2, ',', '.') }}</strong>
                    <small>{{ $account->is_active ? 'Aktif' : 'Tidak aktif' }}</small>
                </article>
            @empty
                <p class="empty-row">Belum ada akun kas atau bank.</p>
            @endforelse
        </div>
    </section>

    <section class="card">
        <h2>Akses Cepat</h2>
        <div class="quick-actions">
            <a class="button" href="{{ route('finance.payments.index') }}">Pembayaran</a>
            <a class="button" href="{{ route('finance.receipts.index') }}">Kas Masuk</a>
            <a class="button" href="{{ route('finance.transfers.index') }}">Transfer</a>
            <a class="button button-secondary" href="{{ route('finance.ledger.index') }}">Buku Kas</a>
        </div>
    </section>

    <section class="card dashboard-table">
        <h2>Pengajuan Siap Dibayar</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Pemohon</th><th>Pengajuan</th><th>Kategori</th><th>Jumlah</th><th>Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarSiapDibayar as $expenseRequest)
                        <tr>
                            <td>{{ $expenseRequest->requester->name ?? 'Pengguna tidak tersedia' }}</td>
                            <td>{{ $expenseRequest->title }}</td>
                            <td>{{ $expenseRequest->category->name }}</td>
                            <td>Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</td>
                            <td><a href="{{ route('finance.payments.index') }}">Buka pembayaran</a></td>
                        </tr>
                    @empty
                        <tr><td class="empty-row" colspan="5">Tidak ada pengajuan yang siap dibayar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card dashboard-table">
        <h2>Transaksi Terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Akun</th><th>Keterangan</th><th>Petugas</th><th>Jumlah</th></tr>
                </thead>
                <tbody>
                    @forelse ($recentEntries as $entry)
                        <tr>
                            <td>{{ $entry->posted_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $entry->cashAccount->name }}</td>
                            <td>{{ $entry->description }}@if ($entry->reference)<br><small>Ref: {{ $entry->reference }}</small>@endif</td>
                            <td>{{ $entry->actor->name ?? 'Pengguna tidak tersedia' }}</td>
                            <td class="{{ $entry->entry_type === 'credit' ? 'amount-credit' : 'amount-debit' }}">
                                {{ $entry->entry_type === 'credit' ? '+' : '-' }}Rp{{ number_format((float) $entry->amount, 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-row" colspan="5">Belum ada transaksi keuangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
