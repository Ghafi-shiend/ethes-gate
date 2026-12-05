{{-- Formulir perubahan kategori pengeluaran. --}}
@extends('admin.master-layout')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori Pengeluaran')
@section('page_description', 'Perbarui nama atau deskripsi kategori.')

@section('content')
    <section class="form-card">
        <h2>Formulir Edit Kategori</h2>
        <p class="form-description">Simpan perubahan informasi kategori.</p>
        <form action="{{ route('admin.expense-categories.update', $expenseCategory) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Kategori *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $expenseCategory->name) }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" maxlength="1000">{{ old('description', $expenseCategory->description) }}</textarea>
                @error('description')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="{{ route('admin.expense-categories.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
