{{-- Formulir revisi untuk pengajuan yang dikembalikan approver. --}}
@extends('layouts.finora')

@section('title', 'Revisi Pengajuan')
@section('page_title', 'Revisi Pengajuan')
@section('page_description', 'Perbaiki pengajuan sesuai catatan approver, lalu kirim kembali.')

@section('content')
    <section class="card">
        <h2>Perbarui Detail Pengajuan</h2>
        <form action="{{ route('pemohon.requests.update', $expenseRequest) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Judul Pengajuan *</label>
                    <input id="title" name="title" maxlength="150" value="{{ old('title', $expenseRequest->title) }}" required>
                </div>
                <div class="form-group">
                    <label for="expense_category_id">Kategori *</label>
                    <select id="expense_category_id" name="expense_category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('expense_category_id', $expenseRequest->expense_category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount">Jumlah (Rp) *</label>
                    <input id="amount" name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" value="{{ old('amount', $expenseRequest->amount) }}" required>
                </div>
                <div class="form-group full">
                    <label for="description">Keterangan *</label>
                    <textarea id="description" name="description" maxlength="5000" required>{{ old('description', $expenseRequest->description) }}</textarea>
                </div>
            </div>
            <div class="actions">
                <button class="button" type="submit">Kirim Revisi</button>
                <a class="button button-secondary" href="{{ route('pemohon.requests.index') }}">Kembali</a>
            </div>
        </form>
    </section>
@endsection
