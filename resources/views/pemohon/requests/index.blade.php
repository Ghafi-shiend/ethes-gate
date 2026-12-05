{{-- Menampilkan riwayat pengajuan milik pemohon. --}}
@extends('layouts.finora')

@section('title', 'Pengajuan Saya')
@section('page_title', 'Pengajuan Pengeluaran')
@section('page_description', 'Buat pengajuan dan pantau status persetujuannya.')

@section('content')
    <section class="card">
        <div class="actions" style="justify-content:space-between;margin-bottom:16px">
            <h2 style="margin:0">Pengajuan Saya</h2>
            <a href="{{ route('pemohon.requests.create') }}" class="button">+ Buat Pengajuan</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($requests as $expenseRequest)
                        <tr>
                            <td>{{ optional($expenseRequest->submitted_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $expenseRequest->title }}</td>
                            <td>{{ $expenseRequest->category->name }}</td>
                            <td>Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</td>
                            <td><span class="badge">{{ str_replace('_', ' ', ucfirst($expenseRequest->status)) }}</span></td>
                            <td>
                                <div class="actions">
                                    <a class="button button-secondary" href="{{ route('pemohon.requests.show', $expenseRequest) }}">Detail</a>
                                    @if ($expenseRequest->status === \App\Models\ExpenseRequest::STATUS_REVISION_REQUESTED)
                                        <a class="button button-gold" href="{{ route('pemohon.requests.edit', $expenseRequest) }}">Revisi</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $requests->links() }}</div>
    </section>
@endsection
