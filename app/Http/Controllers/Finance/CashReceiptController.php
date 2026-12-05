<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashReceipt;
use App\Services\CashTransactionService;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class CashReceiptController extends Controller
{
    /**
     * Menampilkan formulir penerimaan kas dan daftar penerimaan sebelumnya.
     */
    public function index()
    {
        $accounts = CashAccount::where('is_active', true)->orderBy('name')->get();
        $receipts = CashReceipt::with(['cashAccount'])
            ->latest('received_at')
            ->paginate(10);

        return view('finance.receipts.index', compact('accounts', 'receipts'));
    }

    /**
     * Memvalidasi penerimaan kas dan mencatat kredit ledger dalam transaksi.
     */
    public function store(Request $request, CashTransactionService $transactions, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'cash_account_id' => ['required', 'integer', 'exists:cash_accounts,id'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
            'description' => ['required', 'string', 'max:2000'],
            'reference' => ['nullable', 'string', 'max:100'],
        ], [
            'amount.min' => 'Jumlah penerimaan harus lebih besar dari nol.',
            'description.required' => 'Keterangan penerimaan wajib diisi.',
        ]);

        $account = CashAccount::findOrFail($validated['cash_account_id']);
        $transactions->recordReceipt(
            $account,
            $request->user(),
            $validated['amount'],
            $validated['description'],
            $validated['reference'] ?? null
        );
        $auditLogger->log(
            $request->user(),
            'cash_receipt.created',
            "Kas masuk sebesar Rp {$validated['amount']} ke akun '{$account->name}' dicatat.",
            $request->ip()
        );

        return redirect()
            ->route('finance.receipts.index')
            ->with('success', 'Kas masuk berhasil dicatat pada cash ledger.');
    }
}
