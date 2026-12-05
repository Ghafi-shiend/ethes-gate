{{-- Formulir perubahan akun kas atau bank. --}}
@extends('admin.master-layout')

@section('title', 'Edit Akun')
@section('page_title', 'Edit Akun Kas & Bank')
@section('page_description', 'Perbarui informasi dasar akun keuangan.')

@section('content')
    <section class="form-card">
        <h2>Formulir Edit Akun</h2>
        <p class="form-description">Saldo awal tidak dapat bernilai negatif.</p>
        <form action="{{ route('admin.cash-accounts.update', $cashAccount) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Akun *</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $cashAccount->name) }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="account_type">Jenis Akun *</label>
                <select id="account_type" name="account_type" required>
                    <option value="kas" @selected(old('account_type', $cashAccount->account_type) === 'kas')>Kas</option>
                    <option value="bank" @selected(old('account_type', $cashAccount->account_type) === 'bank')>Bank</option>
                </select>
                @error('account_type')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="bank_name">Nama Bank <span>(wajib untuk akun bank)</span></label>
                <input id="bank_name" name="bank_name" type="text" maxlength="100" value="{{ old('bank_name', $cashAccount->bank_name) }}">
                @error('bank_name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="account_number">Nomor Rekening <span>(wajib untuk akun bank)</span></label>
                <input id="account_number" name="account_number" type="text" maxlength="50" value="{{ old('account_number', $cashAccount->account_number) }}">
                @error('account_number')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="opening_balance">Saldo Awal (Rp) *</label>
                <input id="opening_balance" name="opening_balance" type="number" min="0" max="9999999999999.99" step="0.01" value="{{ old('opening_balance', $cashAccount->opening_balance) }}" required>
                @error('opening_balance')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $cashAccount->is_active)) style="width:auto"> Akun aktif</label>
                @error('is_active')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="{{ route('admin.cash-accounts.index') }}" class="button button-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
