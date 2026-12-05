{{-- Formulir penambahan kategori pengeluaran. --}}
@extends('admin.master-layout')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Pengeluaran')
@section('page_description', 'Tambahkan kategori yang digunakan untuk mengelompokkan pengeluaran.')

@section('content')
    <section class="form-card">
        <h2>Formulir Kategori</h2>
        <p class="form-description">Nama kategori harus berbeda dari kategori yang sudah ada.</p>
        <form action="{{ route('admin.expense-categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Kategori *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" maxlength="1000">{{ old('description') }}</textarea>
                @error('description')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Kategori</button>
                <a href="{{ route('admin.expense-categories.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
