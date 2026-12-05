{{-- Formulir penambahan divisi. --}}
@extends('admin.master-layout')

@section('title', 'Tambah Divisi')
@section('page_title', 'Tambah Divisi')
@section('page_description', 'Tambahkan data divisi baru ke ETHES GATE.')

@section('content')
    <section class="form-card">
        <h2>Formulir Divisi</h2>
        <p class="form-description">Lengkapi informasi divisi yang ingin ditambahkan.</p>
        <form action="{{ route('admin.divisions.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Divisi *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi Divisi</label>
                <textarea id="description" name="description" maxlength="1000">{{ old('description') }}</textarea>
                @error('description')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Divisi</button>
                <a href="{{ route('admin.divisions.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
