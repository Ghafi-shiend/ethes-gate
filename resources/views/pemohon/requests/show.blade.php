{{-- Menampilkan rincian dan jejak perubahan pengajuan. --}}
@extends('layouts.finora')

@section('title', 'Detail Pengajuan')
@section('page_title', 'Detail Pengajuan')
@section('page_description', 'Rincian dan riwayat persetujuan pengajuan.')

@section('content')
    <section class="card">
        <h2>{{ $expenseRequest->title }}</h2>
        <p><strong>Status:</strong> <span class="badge">{{ str_replace('_', ' ', ucfirst($expenseRequest->status)) }}</span></p>
        <p><strong>Kategori:</strong> {{ $expenseRequest->category->name }}</p>
        <p><strong>Jumlah:</strong> Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</p>
        <p><strong>Divisi:</strong> {{ $expenseRequest->division->name ?? '-' }}</p>
        <p><strong>Keterangan:</strong><br>{{ $expenseRequest->description }}</p>
        @if ($expenseRequest->payment)
            <p><strong>Dibayar:</strong> {{ $expenseRequest->payment->paid_at->format('d/m/Y H:i') }} melalui {{ $expenseRequest->payment->cashAccount->name }}</p>
        @endif
    </section>
    <section class="card">
        <h2>Riwayat Proses</h2>
        @forelse ($expenseRequest->histories as $history)
            <div class="history">
                <strong>{{ ucfirst(str_replace('_', ' ', $history->action)) }}</strong>
                <small>— {{ $history->created_at->format('d/m/Y H:i') }}, {{ $history->actor->name ?? 'Pengguna tidak tersedia' }}</small>
                @if ($history->notes)<p>{{ $history->notes }}</p>@endif
            </div>
        @empty
            <p>Belum ada riwayat proses.</p>
        @endforelse
        <a class="button button-secondary" href="{{ route('pemohon.requests.index') }}">Kembali</a>
    </section>
@endsection
