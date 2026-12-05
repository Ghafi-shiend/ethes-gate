{{-- Menampilkan riwayat transaksi kas dan bank. --}}
@extends('layouts.finora')

@section('title', 'Buku Kas')
@section('page_title', 'Buku Kas')
@section('page_description', 'Riwayat transaksi dan saldo akun kas maupun bank.')

@section('content')

    {{-- Menentukan route sesuai pengguna yang sedang membuka halaman. --}}
    @php
        $routeLedger = auth()->user()->role === 'admin'
            ? 'admin.ledger.index'
            : 'finance.ledger.index';
    @endphp

    {{-- Ringkasan saldo setiap akun --}}
    <section class="card">
        <h2>Saldo Akun Kas dan Bank</h2>

        <div class="dashboard-grid">
            @forelse ($accounts as $account)
                <div class="card">
                    <h3>{{ $account->name }}</h3>

                    <p>{{ ucfirst($account->account_type) }}</p>

                    <h2>
                        Rp{{ number_format((float) $account->current_balance, 2, ',', '.') }}
                    </h2>

                    <small>
                        Saldo awal:
                        Rp{{ number_format((float) $account->opening_balance, 2, ',', '.') }}
                    </small>
                </div>
            @empty
                <p>Belum ada akun kas atau bank.</p>
            @endforelse
        </div>
    </section>

    {{-- Filter transaksi --}}
    <section class="card">
        <h2>Filter Buku Kas</h2>

        <form method="GET" action="{{ route($routeLedger) }}" class="form-grid">

            <div class="form-group">
                <label for="cash_account_id">Akun</label>
                <select id="cash_account_id" name="cash_account_id">
                    <option value="">Semua akun</option>

                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}"
                            @selected((string) ($filters['cash_account_id'] ?? '') === (string) $account->id)>
                            {{ $account->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="entry_type">Jenis Transaksi</label>
                <select id="entry_type" name="entry_type">
                    <option value="">Semua jenis</option>
                    <option value="debit" @selected(($filters['entry_type'] ?? '') === 'debit')>
                        Keluar
                    </option>
                    <option value="credit" @selected(($filters['entry_type'] ?? '') === 'credit')>
                        Masuk
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="from_date">Dari Tanggal</label>
                <input type="date" id="from_date" name="from_date"
                    value="{{ $filters['from_date'] ?? '' }}">
            </div>

            <div class="form-group">
                <label for="to_date">Sampai Tanggal</label>
                <input type="date" id="to_date" name="to_date"
                    value="{{ $filters['to_date'] ?? '' }}">
            </div>

            <div class="form-group full actions">
                <button class="button" type="submit">Terapkan Filter</button>

                <a class="button button-secondary"
                    href="{{ route($routeLedger) }}">
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- Tabel riwayat transaksi --}}
    <section class="card">
        <h2>Riwayat Transaksi</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Akun</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Referensi</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>{{ $entry->posted_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $entry->cashAccount->name }}</td>

                            <td>
                                <span class="badge">
                                    {{ $entry->entry_type === 'debit' ? 'Keluar' : 'Masuk' }}
                                </span>
                            </td>

                            <td>{{ $entry->description }}</td>

                            <td>
                                Rp{{ number_format((float) $entry->amount, 2, ',', '.') }}
                            </td>

                            <td>{{ $entry->reference ?: '-' }}</td>

                            <td>
                                {{ $entry->actor->name ?? 'Pengguna tidak tersedia' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="7">
                                Belum ada catatan transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $entries->links() }}
        </div>
    </section>

@endsection