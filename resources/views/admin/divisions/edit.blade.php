{{-- Formulir perubahan divisi. --}}
@extends('admin.master-layout')

@section('title', 'Edit Divisi')
@section('page_title', 'Edit Divisi')
@section('page_description', 'Perbarui informasi divisi ETHES GATE.')

@section('content')
    <section class="form-card">
        <h2>Formulir Edit Divisi</h2>
        <p class="form-description">Ubah informasi divisi sesuai kebutuhan.</p>
        <form action="{{ route('admin.divisions.update', $division) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Divisi *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $division->name) }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi Divisi</label>
                <textarea id="description" name="description" maxlength="1000">{{ old('description', $division->description) }}</textarea>
                @error('description')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="{{ route('admin.divisions.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
