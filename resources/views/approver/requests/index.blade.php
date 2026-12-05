{{-- Menampilkan pengajuan yang menunggu keputusan approver. --}}
@extends('layouts.finora')

@section('title', 'Persetujuan')
@section('page_title', 'Persetujuan Pengeluaran')
@section('page_description', 'Tinjau pengajuan dan pilih keputusan yang sesuai.')

@section('content')
    <section class="card">
        <h2>Antrean Pengajuan</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Pemohon</th><th>Judul</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($requests as $expenseRequest)
                        <tr>
                            <td>{{ optional($expenseRequest->submitted_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $expenseRequest->requester->name ?? 'Pengguna tidak tersedia' }}</td>
                            <td>{{ $expenseRequest->title }}</td>
                            <td>{{ $expenseRequest->category->name }}</td>
                            <td>Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</td>
                            <td><a class="button" href="{{ route('approver.requests.show', $expenseRequest) }}">Tinjau</a></td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Tidak ada pengajuan yang menunggu persetujuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $requests->links() }}</div>
    </section>
@endsection
