<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CashAccountController extends Controller
{
    /**
     * Menampilkan, mencari, memfilter, dan membatasi akun per halaman.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'account_type' => ['nullable', Rule::in(['kas', 'bank'])],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $accounts = CashAccount::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('account_number', 'like', "%{$search}%")
                        ->orWhere('bank_name', 'like', "%{$search}%");
                });
            })
            ->when($filters['account_type'] ?? null, fn ($query, $type) => $query->where('account_type', $type))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('is_active', $status === 'aktif'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.cash-accounts.index', compact('accounts', 'filters'));
    }

    /**
     * Menampilkan formulir penambahan akun.
     */
    public function create()
    {
        return view('admin.cash-accounts.create');
    }

    /**
     * Memvalidasi dan menyimpan akun kas atau bank.
     */
    public function store(Request $request, AuditLogger $auditLogger)
    {
        $validated = $this->validatedData($request);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $this->clearBankDetailsForCash($validated);

        $cashAccount = CashAccount::create($validated);
        $auditLogger->log(
            $request->user(),
            'cash_account.created',
            "Akun {$cashAccount->account_type} '{$cashAccount->name}' ditambahkan.",
            $request->ip()
        );

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('success', 'Akun kas atau bank berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir perubahan akun.
     */
    public function edit(CashAccount $cashAccount)
    {
        return view('admin.cash-accounts.edit', compact('cashAccount'));
    }

    /**
     * Memvalidasi dan memperbarui akun kas atau bank.
     */
    public function update(Request $request, CashAccount $cashAccount, AuditLogger $auditLogger)
    {
        $validated = $this->validatedData($request, $cashAccount);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $this->clearBankDetailsForCash($validated);

        $updated = DB::transaction(function () use ($cashAccount, $validated) {
            $lockedAccount = CashAccount::query()
                ->lockForUpdate()
                ->findOrFail($cashAccount->id);

            // Saldo awal tidak boleh diubah setelah akun memiliki riwayat ledger.
            $hasLedger = CashLedgerEntry::where('cash_account_id', $lockedAccount->id)->exists();
            $openingBalanceChanged = CashAccount::whereKey($lockedAccount->id)
                ->whereRaw('opening_balance <> ?', [$validated['opening_balance']])
                ->exists();

            if ($hasLedger && $openingBalanceChanged) {
                return false;
            }

            $lockedAccount->update($validated);

            return true;
        });

        if (!$updated) {
            return back()
                ->withErrors(['opening_balance' => 'Saldo awal tidak dapat diubah setelah transaksi tercatat.'])
                ->withInput();
        }

        $cashAccount->refresh();
        $auditLogger->log(
            $request->user(),
            'cash_account.updated',
            "Akun {$cashAccount->account_type} '{$cashAccount->name}' diperbarui.",
            $request->ip()
        );

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('success', 'Akun kas atau bank berhasil diperbarui.');
    }

    /**
     * Menghapus akun yang dipilih.
     */
    public function destroy(CashAccount $cashAccount, Request $request, AuditLogger $auditLogger)
    {
        $deleted = DB::transaction(function () use ($cashAccount) {
            $lockedAccount = CashAccount::query()
                ->lockForUpdate()
                ->findOrFail($cashAccount->id);

            // Akun yang sudah memiliki catatan keuangan harus tetap disimpan.
            if ($lockedAccount->ledgerEntries()->exists()) {
                return false;
            }

            $lockedAccount->delete();

            return true;
        });

        if (!$deleted) {
            return redirect()
                ->route('admin.cash-accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $auditLogger->log(
            $request->user(),
            'cash_account.deleted',
            "Akun {$cashAccount->account_type} '{$cashAccount->name}' dihapus.",
            $request->ip()
        );

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('success', 'Akun kas atau bank berhasil dihapus.');
    }

    /**
     * Menjalankan validasi bersama untuk tambah dan ubah akun.
     */
    private function validatedData(Request $request, ?CashAccount $cashAccount = null): array
    {
        $accountNumberRule = Rule::unique('cash_accounts', 'account_number');

        if ($cashAccount) {
            $accountNumberRule->ignore($cashAccount->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'account_type' => ['required', Rule::in(['kas', 'bank'])],
            'account_number' => [
                'nullable',
                'required_if:account_type,bank',
                'string',
                'max:50',
                $accountNumberRule,
            ],
            'bank_name' => [
                'nullable',
                'required_if:account_type,bank',
                'string',
                'max:100',
            ],
            'opening_balance' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Nama akun wajib diisi.',
            'account_type.required' => 'Jenis akun wajib dipilih.',
            'account_number.required_if' => 'Nomor rekening wajib diisi untuk akun bank.',
            'account_number.unique' => 'Nomor rekening sudah digunakan.',
            'bank_name.required_if' => 'Nama bank wajib diisi untuk akun bank.',
            'opening_balance.required' => 'Saldo awal wajib diisi.',
            'opening_balance.min' => 'Saldo awal tidak boleh negatif.',
        ]);
    }

    /**
     * Mengosongkan informasi bank bila jenis akun adalah kas.
     */
    private function clearBankDetailsForCash(array &$validated): void
    {
        if ($validated['account_type'] === 'kas') {
            $validated['account_number'] = null;
            $validated['bank_name'] = null;
        }
    }
}
