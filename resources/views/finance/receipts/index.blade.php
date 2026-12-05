{{-- Menampilkan formulir kas masuk dan daftar penerimaan yang tersimpan. --}}
@extends('layouts.finora')

@section('title', 'Kas Masuk')
@section('page_title', 'Pencatatan Kas Masuk')
@section('page_description', 'Setiap penerimaan menambah saldo dan membuat entri ledger.')

@section('content')
    <section class="card">
        <h2>Catat Penerimaan</h2>
        <form action="{{ route('finance.receipts.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="cash_account_id">Akun Tujuan *</label>
                    <select id="cash_account_id" name="cash_account_id" required>
                        <option value="">Pilih akun aktif</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected((string) old('cash_account_id') === (string) $account->id)>{{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount">Jumlah (Rp) *</label>
                    <input id="amount" name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" value="{{ old('amount') }}" required>
                </div>
                <div class="form-group">
                    <label for="reference">Referensi</label>
                    <input id="reference" name="reference" maxlength="100" value="{{ old('reference') }}">
                </div>
                <div class="form-group full">
                    <label for="description">Keterangan *</label>
                    <textarea id="description" name="description" maxlength="2000" required>{{ old('description') }}</textarea>
                </div>
            </div>
            <button class="button" type="submit">Simpan Kas Masuk</button>
        </form>
    </section>

    <section class="card">
        <h2>Riwayat Penerimaan</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Akun</th><th>Keterangan</th><th>Jumlah</th><th>Referensi</th></tr></thead>
                <tbody>
                    @forelse ($receipts as $receipt)
                        <tr>
                            <td>{{ $receipt->received_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $receipt->cashAccount->name }}</td>
                            <td>{{ $receipt->description }}</td>
                            <td>Rp{{ number_format((float) $receipt->amount, 2, ',', '.') }}</td>
                            <td>{{ $receipt->reference ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="5">Belum ada kas masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $receipts->links() }}</div>
    </section>
@endsection
