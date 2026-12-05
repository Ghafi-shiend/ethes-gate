<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashTransfer;
use App\Services\CashTransactionService;
use Illuminate\Http\Request;

class CashTransferController extends Controller
{
    /**
     * Menampilkan formulir transfer dan daftar transfer sebelumnya.
     */
    public function index()
    {
        $accounts = CashAccount::where('is_active', true)->orderBy('name')->get();
        $transfers = CashTransfer::with(['sourceAccount', 'destinationAccount'])
            ->latest('transferred_at')
            ->paginate(10);

        return view('finance.transfers.index', compact('accounts', 'transfers'));
    }

    /**
     * Memvalidasi dan memindahkan saldo antar akun secara atomik.
     */
    public function store(Request $request, CashTransactionService $transactions)
    {
        $validated = $request->validate([
            'source_account_id' => ['required', 'integer', 'exists:cash_accounts,id'],
            'destination_account_id' => [
                'required',
                'integer',
                'different:source_account_id',
                'exists:cash_accounts,id',
            ],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
            'reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'destination_account_id.different' => 'Akun sumber dan tujuan harus berbeda.',
            'amount.min' => 'Jumlah transfer harus lebih besar dari nol.',
        ]);

        $transactions->transfer(
            CashAccount::findOrFail($validated['source_account_id']),
            CashAccount::findOrFail($validated['destination_account_id']),
            $request->user(),
            $validated['amount'],
            $validated['reference'] ?? null,
            $validated['description'] ?? null
        );

        return redirect()
            ->route('finance.transfers.index')
            ->with('success', 'Transfer berhasil dicatat pada kedua akun.');
    }
}
