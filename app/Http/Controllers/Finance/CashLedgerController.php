<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CashLedgerController extends Controller
{
    /**
     * Menampilkan riwayat transaksi kas dan bank.
     */
    public function index(Request $request)
    {
        // Memvalidasi filter pencarian.
        $filters = $request->validate([
            'cash_account_id' => ['nullable', 'integer', 'exists:cash_accounts,id'],
            'entry_type' => ['nullable', Rule::in(['debit', 'credit'])],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        // Mengambil data transaksi ledger.
        $entries = CashLedgerEntry::with([
            'cashAccount',
            'actor',
            'expenseRequest',
            'payment',
            'receipt',
            'transfer',
        ])
            ->when($filters['cash_account_id'] ?? null, function ($query, $accountId) {
                $query->where('cash_account_id', $accountId);
            })
            ->when($filters['entry_type'] ?? null, function ($query, $entryType) {
                $query->where('entry_type', $entryType);
            })
            ->when($filters['from_date'] ?? null, function ($query, $date) {
                $query->whereDate('posted_at', '>=', $date);
            })
            ->when($filters['to_date'] ?? null, function ($query, $date) {
                $query->whereDate('posted_at', '<=', $date);
            })
            ->latest('posted_at')
            ->paginate(15)
            ->withQueryString();

        // Mengambil seluruh akun kas dan bank.
        $accounts = CashAccount::orderBy('name')->get();

        // Menghitung saldo aktual setiap akun.
        foreach ($accounts as $account) {
            $account->current_balance = $account->currentBalance();
        }

        return view('finance.ledger.index', compact(
            'entries',
            'accounts',
            'filters'
        ));
    }
}