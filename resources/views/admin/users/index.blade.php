{{-- Menampilkan daftar pengguna dengan pencarian, filter, dan pagination. --}}
@extends('admin.master-layout')

@section('title', 'Data Pengguna')
@section('page_title', 'Data Pengguna')
@section('page_description', 'Cari, filter, dan kelola akun pengguna ETHES GATE.')

@section('content')
    <section class="content-card">
        <div class="card-header">
            <h2>Daftar Pengguna</h2>
            <a href="{{ route('admin.users.create') }}" class="button">+ Tambah Pengguna</a>
        </div>
        <form class="filters" method="GET" action="{{ route('admin.users.index') }}">
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau email">
            <select name="role">
                <option value="">Semua role</option>
                @foreach (['admin' => 'Admin', 'pemohon' => 'Pemohon', 'approver' => 'Approver', 'finance' => 'Finance'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="division_id">
                <option value="">Semua divisi</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" @selected((string) ($filters['division_id'] ?? '') === (string) $division->id)>{{ $division->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="button">Terapkan</button>
            <a href="{{ route('admin.users.index') }}" class="button button-secondary">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No.</th><th>Nama</th><th>Email</th><th>Role</th><th>Divisi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->divisionData->name ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="button button-gold">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Tidak ada data pengguna yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $users->links() }}</div>
    </section>
@endsection
