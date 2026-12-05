{{-- Menampilkan rincian pengajuan dan formulir keputusan approver. --}}
@extends('layouts.finora')

@section('title', 'Tinjau Pengajuan')
@section('page_title', 'Tinjau Pengajuan')
@section('page_description', 'Keputusan approval akan disimpan sebagai riwayat permanen.')

@section('content')
    <section class="card">
        <h2>{{ $expenseRequest->title }}</h2>
        <p><strong>Pemohon:</strong> {{ $expenseRequest->requester->name ?? 'Pengguna tidak tersedia' }}</p>
        <p><strong>Divisi:</strong> {{ $expenseRequest->division->name ?? '-' }}</p>
        <p><strong>Kategori:</strong> {{ $expenseRequest->category->name }}</p>
        <p><strong>Jumlah:</strong> Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</p>
        <p><strong>Status:</strong> <span class="badge">{{ str_replace('_', ' ', ucfirst($expenseRequest->status)) }}</span></p>
        <p><strong>Keterangan:</strong><br>{{ $expenseRequest->description }}</p>
    </section>

    @if ($expenseRequest->status === \App\Models\ExpenseRequest::STATUS_PENDING)
        <section class="card">
            <h2>Keputusan</h2>
            <form action="{{ route('approver.requests.approve', $expenseRequest) }}" method="POST" style="margin-bottom:18px">
                @csrf
                <div class="form-group">
                    <label for="approve_notes">Catatan persetujuan (opsional)</label>
                    <textarea id="approve_notes" name="notes" maxlength="1000"></textarea>
                </div>
                <button class="button" type="submit">Setujui Pengajuan</button>
            </form>

            <form action="{{ route('approver.requests.return', $expenseRequest) }}" method="POST" style="margin-bottom:18px">
                @csrf
                <div class="form-group">
                    <label for="return_notes">Catatan revisi *</label>
                    <textarea id="return_notes" name="notes" minlength="3" maxlength="1000" required></textarea>
                </div>
                <button class="button button-gold" type="submit">Kembalikan untuk Revisi</button>
            </form>

            <form action="{{ route('approver.requests.reject', $expenseRequest) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="reject_notes">Alasan penolakan *</label>
                    <textarea id="reject_notes" name="notes" minlength="3" maxlength="1000" required></textarea>
                </div>
                <button class="button button-danger" type="submit">Tolak Pengajuan</button>
            </form>
        </section>
    @endif

    <section class="card">
        <h2>Riwayat Keputusan</h2>
        @forelse ($expenseRequest->histories as $history)
            <div class="history">
                <strong>{{ ucfirst(str_replace('_', ' ', $history->action)) }}</strong>
                <small>— {{ $history->created_at->format('d/m/Y H:i') }}, {{ $history->actor->name ?? 'Pengguna tidak tersedia' }}</small>
                @if ($history->notes)<p>{{ $history->notes }}</p>@endif
            </div>
        @empty
            <p>Belum ada riwayat keputusan.</p>
        @endforelse
        <a class="button button-secondary" href="{{ route('approver.requests.index') }}">Kembali ke Antrean</a>
    </section>
@endsection
