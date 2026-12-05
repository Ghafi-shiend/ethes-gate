{{-- Formulir perubahan informasi akun pengguna. --}}
@extends('admin.master-layout')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')
@section('page_description', 'Perbarui data dan hak akses pengguna.')

@section('content')
    <section class="form-card">
        <h2>Formulir Edit Pengguna</h2>
        <p class="form-description">Kosongkan password jika tidak ingin menggantinya.</p>
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama *</label>
                <input id="name" name="name" type="text" maxlength="255" value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" maxlength="255" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="role">Role *</label>
                <select id="role" name="role" required>
                    @foreach (['admin' => 'Admin', 'pemohon' => 'Pemohon', 'approver' => 'Approver', 'finance' => 'Finance'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="division_id">Divisi</label>
                <select id="division_id" name="division_id">
                    <option value="">Tanpa divisi</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" @selected((string) old('division_id', $user->division_id) === (string) $division->id)>{{ $division->name }}</option>
                    @endforeach
                </select>
                @error('division_id')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">Password Baru</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
