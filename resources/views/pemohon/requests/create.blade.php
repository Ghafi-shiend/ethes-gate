{{-- Formulir pengajuan pengeluaran baru. --}}
@extends('layouts.finora')

@section('title', 'Buat Pengajuan')
@section('page_title', 'Buat Pengajuan Pengeluaran')
@section('page_description', 'Isi informasi kebutuhan dana untuk diajukan kepada approver.')

@section('content')
    <section class="card">
        <h2>Detail Pengajuan</h2>
        <form action="{{ route('pemohon.requests.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Judul Pengajuan *</label>
                    <input id="title" name="title" maxlength="150" value="{{ old('title') }}" required>
                    @error('title')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="expense_category_id">Kategori *</label>
                    <select id="expense_category_id" name="expense_category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('expense_category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('expense_category_id')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="amount">Jumlah (Rp) *</label>
                    <input id="amount" name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" value="{{ old('amount') }}" required>
                    @error('amount')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label for="description">Keterangan *</label>
                    <textarea id="description" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
                    @error('description')<div class="error-text">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="actions">
                <button class="button" type="submit">Kirim Pengajuan</button>
                <a class="button button-secondary" href="{{ route('pemohon.requests.index') }}">Kembali</a>
            </div>
        </form>
    </section>
@endsection
