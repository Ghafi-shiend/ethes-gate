{{-- Menampilkan kategori pengeluaran dengan pencarian dan pagination. --}}
@extends('admin.master-layout')

@section('title', 'Kategori Pengeluaran')
@section('page_title', 'Kategori Pengeluaran')
@section('page_description', 'Cari dan kelola kategori untuk transaksi pengeluaran.')

@section('content')
    <section class="content-card">
        <div class="card-header">
            <h2>Daftar Kategori</h2>
            <a href="{{ route('admin.expense-categories.create') }}" class="button">+ Tambah Kategori</a>
        </div>
        <form class="filters" method="GET" action="{{ route('admin.expense-categories.index') }}">
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau deskripsi">
            <button type="submit" class="button">Cari</button>
            <a href="{{ route('admin.expense-categories.index') }}" class="button button-secondary">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No.</th><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.expense-categories.edit', $category) }}" class="button button-gold">Edit</a>
                                    <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada kategori yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $categories->links() }}</div>
    </section>
@endsection
