{{-- Menampilkan formulir transfer dan daftar transfer antar akun. --}}
@extends('layouts.finora')

@section('title', 'Transfer')
@section('page_title', 'Transfer Antar Akun')
@section('page_description', 'Transfer mencatat debit dan kredit dalam satu transaksi database.')

@section('content')
    <section class="card">
        <h2>Buat Transfer</h2>
        <form action="{{ route('finance.transfers.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="source_account_id">Akun Sumber *</label>
                    <select id="source_account_id" name="source_account_id" required>
                        <option value="">Pilih akun sumber</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected((string) old('source_account_id') === (string) $account->id)>{{ $account->name }} — Rp{{ number_format((float) $account->currentBalance(), 2, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="destination_account_id">Akun Tujuan *</label>
                    <select id="destination_account_id" name="destination_account_id" required>
                        <option value="">Pilih akun tujuan</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected((string) old('destination_account_id') === (string) $account->id)>{{ $account->name }}</option>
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
                    <label for="description">Keterangan</label>
                    <textarea id="description" name="description" maxlength="2000">{{ old('description') }}</textarea>
                </div>
            </div>
            <button class="button" type="submit">Proses Transfer</button>
        </form>
    </section>

    <section class="card">
        <h2>Riwayat Transfer</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Dari</th><th>Ke</th><th>Jumlah</th><th>Referensi</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse ($transfers as $transfer)
                        <tr>
                            <td>{{ $transfer->transferred_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transfer->sourceAccount->name }}</td>
                            <td>{{ $transfer->destinationAccount->name }}</td>
                            <td>Rp{{ number_format((float) $transfer->amount, 2, ',', '.') }}</td>
                            <td>{{ $transfer->reference ?: '-' }}</td>
                            <td>{{ $transfer->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Belum ada transfer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $transfers->links() }}</div>
    </section>
@endsection
