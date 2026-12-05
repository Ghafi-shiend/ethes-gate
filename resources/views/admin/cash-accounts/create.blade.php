{{-- Formulir penambahan akun kas atau bank. --}}
@extends('admin.master-layout')

@section('title', 'Tambah Akun')
@section('page_title', 'Tambah Akun Kas & Bank')
@section('page_description', 'Masukkan informasi dasar akun keuangan perusahaan.')

@section('content')
    <section class="form-card">
        <h2>Formulir Akun</h2>
        <p class="form-description">Saldo awal harus bernilai nol atau lebih.</p>
        <form action="{{ route('admin.cash-accounts.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Akun *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="account_type">Jenis Akun *</label>
                <select id="account_type" name="account_type" required>
                    <option value="">Pilih jenis akun</option>
                    <option value="kas" @selected(old('account_type') === 'kas')>Kas</option>
                    <option value="bank" @selected(old('account_type') === 'bank')>Bank</option>
                </select>
                @error('account_type')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="bank_name">Nama Bank <span>(wajib untuk akun bank)</span></label>
                <input id="bank_name" name="bank_name" type="text" maxlength="100" value="{{ old('bank_name') }}">
                @error('bank_name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="account_number">Nomor Rekening <span>(wajib untuk akun bank)</span></label>
                <input id="account_number" name="account_number" type="text" maxlength="50" value="{{ old('account_number') }}">
                @error('account_number')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="opening_balance">Saldo Awal (Rp) *</label>
                <input id="opening_balance" name="opening_balance" type="number" min="0" max="9999999999999.99" step="0.01" value="{{ old('opening_balance', '0.00') }}" required>
                @error('opening_balance')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label><input name="is_active" type="checkbox" value="1" @checked(old('is_active', '1')) style="width:auto"> Akun aktif</label>
                @error('is_active')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Akun</button>
                <a href="{{ route('admin.cash-accounts.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
