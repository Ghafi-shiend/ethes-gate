<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\CashReceipt;
use App\Models\CashTransfer;
use App\Models\ExpenseRequest;
use App\Services\MonthlyPaymentSummary;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan kas, aktivitas transaksi, dan akses cepat Finance.
     */
    public function index(MonthlyPaymentSummary $paymentSummary)
    {
        // Menyiapkan akun dengan saldo aktual dari saldo awal dan seluruh ledger.
        $accounts = CashAccount::orderBy('account_type')->orderBy('name')->get();
        $accounts->each(function (CashAccount $account) {
            $account->setAttribute('current_balance', $account->currentBalance());
        });

        // Membatasi ringkasan transaksi pada bulan berjalan.
        $awalBulan = now()->startOfMonth();
        $akhirBulan = now()->endOfMonth();
        $ringkasanPembayaran = $paymentSummary->currentMonth();
        $penerimaanBulanIni = CashReceipt::whereBetween('received_at', [$awalBulan, $akhirBulan])->sum('amount');
        $transferBulanIni = CashTransfer::whereBetween('transferred_at', [$awalBulan, $akhirBulan]);
        $jumlahTransferBulanIni = (clone $transferBulanIni)->count();
        $nilaiTransferBulanIni = $transferBulanIni->sum('amount');

        // Mengambil pengajuan yang telah disetujui tetapi belum dibayar.
        $pengajuanSiapDibayar = ExpenseRequest::with(['requester', 'category'])
            ->where('status', ExpenseRequest::STATUS_APPROVED)
            ->whereDoesntHave('payment');
        $daftarSiapDibayar = (clone $pengajuanSiapDibayar)
            ->latest('submitted_at')
            ->limit(5)
            ->get();

        // Mengambil aktivitas ledger terbaru untuk ditampilkan pada dashboard.
        $recentEntries = CashLedgerEntry::with(['cashAccount', 'actor'])
            ->latest('posted_at')
            ->limit(10)
            ->get();

        return view('finance.dashboard', [
            'totalSaldo' => $this->balanceTotal(),
            'accounts' => $accounts,
            'jumlahSiapDibayar' => (clone $pengajuanSiapDibayar)->count(),
            'nilaiSiapDibayar' => $pengajuanSiapDibayar->sum('amount'),
            'daftarSiapDibayar' => $daftarSiapDibayar,
            'jumlahPembayaranAktifBulanIni' => $ringkasanPembayaran['jumlah_pembayaran_aktif'],
            'pembayaranAktifBulanIni' => $ringkasanPembayaran['nominal_pembayaran_aktif'],
            'jumlahPembatalanBulanIni' => $ringkasanPembayaran['jumlah_pembatalan'],
            'nominalPembatalanBulanIni' => $ringkasanPembayaran['nominal_pembatalan'],
            'pengeluaranBersihBulanIni' => $ringkasanPembayaran['pengeluaran_bersih'],
            'penerimaanBulanIni' => $penerimaanBulanIni,
            'jumlahTransferBulanIni' => $jumlahTransferBulanIni,
            'nilaiTransferBulanIni' => $nilaiTransferBulanIni,
            'recentEntries' => $recentEntries,
        ]);
    }

    /**
     * Menjumlahkan saldo seluruh akun menggunakan perhitungan desimal database.
     */
    private function balanceTotal(): string
    {
        $balance = CashAccount::query()
            ->selectRaw("
                COALESCE(SUM(
                    opening_balance
                    + COALESCE((
                        SELECT SUM(amount)
                        FROM cash_ledger_entries
                        WHERE cash_account_id = cash_accounts.id
                        AND entry_type = 'credit'
                    ), 0)
                    - COALESCE((
                        SELECT SUM(amount)
                        FROM cash_ledger_entries
                        WHERE cash_account_id = cash_accounts.id
                        AND entry_type = 'debit'
                    ), 0)
                ), 0) AS total_balance
            ")
            ->value('total_balance');

        return (string) $balance;
    }
}
