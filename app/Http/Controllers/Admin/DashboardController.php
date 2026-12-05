<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashReceipt;
use App\Models\CashTransfer;
use App\Models\CashLedgerEntry;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Services\MonthlyPaymentSummary;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama Admin ETHES GATE.
     */
    public function index(MonthlyPaymentSummary $paymentSummary)
    {
        // Mengambil saldo terkini setiap akun, termasuk akun yang sudah tidak aktif.
        $accounts = CashAccount::orderBy('account_type')->orderBy('name')->get();
        $accounts->each(function (CashAccount $account) {
            $account->setAttribute('current_balance', $account->currentBalance());
        });

        // Menghitung ringkasan transaksi dan pembayaran bulan berjalan.
        $awalBulan = now()->startOfMonth();
        $akhirBulan = now()->endOfMonth();
        $ringkasanPembayaran = $paymentSummary->currentMonth();
        $penerimaanBulanIni = CashReceipt::whereBetween('received_at', [$awalBulan, $akhirBulan])->sum('amount');
        $transferBulanIni = CashTransfer::whereBetween('transferred_at', [$awalBulan, $akhirBulan]);
        $jumlahTransferBulanIni = (clone $transferBulanIni)->count();
        $nilaiTransferBulanIni = $transferBulanIni->sum('amount');

        // Menghitung seluruh transaksi yang pernah dicatat.
        $totalTransaksi =
            ExpensePayment::count()
            + CashReceipt::count()
            + CashTransfer::count();

        // Mengambil transaksi dan keputusan pengajuan terbaru untuk pemantauan.
        $recentEntries = CashLedgerEntry::with(['cashAccount', 'actor'])
            ->latest('posted_at')
            ->limit(8)
            ->get();
        $recentHistories = ExpenseRequestHistory::with(['expenseRequest', 'actor'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalSaldo' => $this->balanceTotal(),
            'saldoKas' => $this->balanceTotal('kas'),
            'saldoBank' => $this->balanceTotal('bank'),
            'totalPengajuan' => ExpenseRequest::count(),
            'menungguPersetujuan' => ExpenseRequest::where('status', ExpenseRequest::STATUS_PENDING)->count(),
            'totalTransaksi' => $totalTransaksi,
            'jumlahPembayaranAktifBulanIni' => $ringkasanPembayaran['jumlah_pembayaran_aktif'],
            'pembayaranAktifBulanIni' => $ringkasanPembayaran['nominal_pembayaran_aktif'],
            'jumlahPembatalanBulanIni' => $ringkasanPembayaran['jumlah_pembatalan'],
            'nominalPembatalanBulanIni' => $ringkasanPembayaran['nominal_pembatalan'],
            'pengeluaranBersihBulanIni' => $ringkasanPembayaran['pengeluaran_bersih'],
            'penerimaanBulanIni' => $penerimaanBulanIni,
            'jumlahTransferBulanIni' => $jumlahTransferBulanIni,
            'nilaiTransferBulanIni' => $nilaiTransferBulanIni,
            'accounts' => $accounts,
            'recentEntries' => $recentEntries,
            'recentHistories' => $recentHistories,
        ]);
    }

    /**
     * Menjumlahkan saldo awal dan seluruh perubahan ledger dengan presisi database.
     */
    private function balanceTotal(?string $accountType = null): string
    {
        $query = CashAccount::query();

        if ($accountType !== null) {
            $query->where('account_type', $accountType);
        }

        $balance = $query->selectRaw("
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
        ")->value('total_balance');

        return (string) $balance;
    }
}   