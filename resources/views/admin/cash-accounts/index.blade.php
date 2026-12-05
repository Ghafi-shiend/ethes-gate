{{-- Menampilkan akun kas dan bank dengan pencarian, filter, dan pagination. --}}
@extends('admin.master-layout')

@section('title', 'Akun Kas dan Bank')
@section('page_title', 'Akun Kas & Bank')
@section('page_description', 'Cari, filter, dan kelola akun kas dan bank ETHES GATE.')

@section('content')
    <section class="content-card">
        <div class="card-header">
            <h2>Daftar Akun</h2>
            <a href="{{ route('admin.cash-accounts.create') }}" class="button">+ Tambah Akun</a>
        </div>
        <form class="filters" method="GET" action="{{ route('admin.cash-accounts.index') }}">
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama, nomor, atau bank">
            <select name="account_type">
                <option value="">Semua jenis</option>
                <option value="kas" @selected(($filters['account_type'] ?? '') === 'kas')>Kas</option>
                <option value="bank" @selected(($filters['account_type'] ?? '') === 'bank')>Bank</option>
            </select>
            <select name="status">
                <option value="">Semua status</option>
                <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="button">Terapkan</button>
            <a href="{{ route('admin.cash-accounts.index') }}" class="button button-secondary">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No.</th><th>Nama Akun</th><th>Jenis</th><th>Bank / Nomor</th><th>Saldo Awal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr>
                            <td>{{ $accounts->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $account->name }}</strong></td>
                            <td><span class="badge">{{ ucfirst($account->account_type) }}</span></td>
                            <td>{{ $account->account_type === 'bank' ? $account->bank_name.' / '.$account->account_number : '-' }}</td>
                            <td>Rp{{ number_format((float) $account->opening_balance, 2, ',', '.') }}</td>
                            <td>{{ $account->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.cash-accounts.edit', $account) }}" class="button button-gold">Edit</a>
                                    <form action="{{ route('admin.cash-accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada akun yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $accounts->links() }}</div>
    </section>
@endsection
