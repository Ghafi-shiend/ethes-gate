{{-- Menampilkan daftar divisi dengan pencarian dan pagination. --}}
@extends('admin.master-layout')

@section('title', 'Data Divisi')
@section('page_title', 'Data Divisi')
@section('page_description', 'Cari dan kelola data divisi perusahaan ETHES GATE.')

@section('content')
    <section class="content-card">
        <div class="card-header">
            <h2>Daftar Divisi</h2>
            <a href="{{ route('admin.divisions.create') }}" class="button">+ Tambah Divisi</a>
        </div>

        <form class="filters" method="GET" action="{{ route('admin.divisions.index') }}">
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau deskripsi">
            <button type="submit" class="button">Cari</button>
            <a href="{{ route('admin.divisions.index') }}" class="button button-secondary">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>No.</th><th>Nama Divisi</th><th>Deskripsi</th><th>Jumlah Pengguna</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($divisions as $division)
                        <tr>
                            <td>{{ $divisions->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $division->name }}</strong></td>
                            <td>{{ $division->description ?: '-' }}</td>
                            <td><span class="badge">{{ $division->users_count }} pengguna</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.divisions.edit', $division) }}" class="button button-gold">Edit</a>
                                    <form action="{{ route('admin.divisions.destroy', $division) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus divisi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Belum ada data divisi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $divisions->links() }}</div>
    </section>
@endsection
