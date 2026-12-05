{{-- Menampilkan pengajuan disetujui untuk dibayar dan riwayat pembayaran. --}}
@extends('layouts.finora')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran Pengeluaran')
@section('page_description', 'Bayar hanya pengajuan yang telah disetujui dan belum pernah dibayar.')

@section('content')
    <section class="card">
        <h2>Pengajuan Siap Dibayar</h2>
        @if ($accounts->isEmpty())
            <div class="alert error">Belum ada akun kas/bank aktif untuk pembayaran.</div>
        @endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>Pemohon</th><th>Pengajuan</th><th>Kategori</th><th>Jumlah</th><th>Akun Pembayaran</th></tr></thead>
                <tbody>
                    @forelse ($requests as $expenseRequest)
                        <tr>
                            <td>{{ $expenseRequest->requester->name ?? 'Pengguna tidak tersedia' }}</td>
                            <td>{{ $expenseRequest->title }}</td>
                            <td>{{ $expenseRequest->category->name }}</td>
                            <td>Rp{{ number_format((float) $expenseRequest->amount, 2, ',', '.') }}</td>
                            <td>
                                @if ($accounts->isNotEmpty())
                                    <form action="{{ route('finance.payments.store', $expenseRequest) }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <select name="cash_account_id" required>
                                                <option value="">Pilih akun</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->name }} — Rp{{ number_format((float) $account->currentBalance(), 2, ',', '.') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input name="reference"
                                                   maxlength="100"
                                                   placeholder="{{ $expenseRequest->payments_count > 0 ? 'Referensi pembayaran baru (wajib)' : 'Nomor referensi (opsional)' }}"
                                                   @if ($expenseRequest->payments_count > 0) required @endif>
                                        </div>
                                        <button class="button" type="submit">Bayar</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="5">Tidak ada pengajuan yang menunggu pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $requests->links() }}</div>
    </section>

    <section class="card">
        <h2>Riwayat Pembayaran</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengajuan</th>
                        <th>Akun</th>
                        <th>Jumlah</th>
                        <th>Referensi</th>
                        <th>Status</th>
                        <th>Informasi Pembatalan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $payment->expenseRequest->title }}</td>
                            <td>{{ $payment->cashAccount->name }}</td>
                            <td>Rp{{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                            <td>{{ $payment->reference ?: '-' }}</td>
                            <td>
                                @if ($payment->cancelled_at === null && $payment->active_expense_request_id !== null)
                                    <span class="badge">Aktif</span>
                                @else
                                    <span class="badge">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if ($payment->cancelled_at)
                                    {{ $payment->cancelled_at->format('d/m/Y H:i') }}<br>
                                    {{ $payment->cancellationActor->name ?? 'Pengguna tidak tersedia' }}<br>
                                    {{ $payment->cancellation_reason }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($payment->cancelled_at === null && $payment->active_expense_request_id !== null)
                                    <form action="{{ route('finance.payments.cancel', $payment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Batalkan pembayaran ini? Mutasi pembalik akan dicatat pada cash ledger.');">
                                        @csrf
                                        <div class="form-group">
                                            <textarea name="cancellation_reason"
                                                      maxlength="2000"
                                                      placeholder="Alasan pembatalan wajib diisi"
                                                      required>{{ old('cancellation_reason') }}</textarea>
                                        </div>
                                        <button class="button button-danger" type="submit">Batalkan</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="8">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $payments->links() }}</div>
    </section>
@endsection
