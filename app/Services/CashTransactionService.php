<?php

namespace App\Services;

use App\Models\CashAccount;
use App\Models\CashLedgerEntry;
use App\Models\CashReceipt;
use App\Models\CashTransfer;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashTransactionService
{
    /**
     * Membayar pengajuan yang sudah disetujui dan mencatat debit ledger secara atomik.
     */
    public function payApprovedRequest(ExpenseRequest $expenseRequest, CashAccount $cashAccount, User $finance, ?string $reference): ExpensePayment
    {
        return DB::transaction(function () use ($expenseRequest, $cashAccount, $finance, $reference) {
            $lockedRequest = ExpenseRequest::query()
                ->lockForUpdate()
                ->findOrFail($expenseRequest->id);

            if ($lockedRequest->status !== ExpenseRequest::STATUS_APPROVED) {
                throw ValidationException::withMessages([
                    'expense_request' => 'Pengajuan harus disetujui sebelum dapat dibayar.',
                ]);
            }

            if ($lockedRequest->payment()->exists()) {
                throw ValidationException::withMessages([
                    'expense_request' => 'Pengajuan ini sudah pernah dibayar.',
                ]);
            }

            // Pembayaran ulang harus memakai referensi baru yang tidak pernah dipakai pengajuan ini.
            $previousPayments = $lockedRequest->payments()->get(['id', 'reference']);
            if ($previousPayments->isNotEmpty()) {
                if (blank($reference)) {
                    throw ValidationException::withMessages([
                        'reference' => 'Referensi baru wajib diisi untuk pembayaran ulang.',
                    ]);
                }

                if ($previousPayments->contains('reference', $reference)) {
                    throw ValidationException::withMessages([
                        'reference' => 'Referensi pembayaran harus berbeda dari pembayaran sebelumnya.',
                    ]);
                }
            }

            $lockedAccount = CashAccount::query()
                ->lockForUpdate()
                ->findOrFail($cashAccount->id);

            if (!$lockedAccount->is_active) {
                throw ValidationException::withMessages([
                    'cash_account_id' => 'Akun kas atau bank sedang nonaktif.',
                ]);
            }

            if (!$lockedAccount->hasSufficientBalance((string) $lockedRequest->amount)) {
                throw ValidationException::withMessages([
                    'cash_account_id' => 'Saldo akun tidak mencukupi untuk pembayaran ini.',
                ]);
            }

            $paidAt = now();
            $payment = ExpensePayment::create([
                'expense_request_id' => $lockedRequest->id,
                'active_expense_request_id' => $lockedRequest->id,
                'cash_account_id' => $lockedAccount->id,
                'paid_by' => $finance->id,
                'amount' => $lockedRequest->amount,
                'reference' => $reference,
                'paid_at' => $paidAt,
            ]);

            CashLedgerEntry::create([
                'cash_account_id' => $lockedAccount->id,
                'actor_id' => $finance->id,
                'expense_request_id' => $lockedRequest->id,
                'expense_payment_id' => $payment->id,
                'entry_type' => 'debit',
                'amount' => $lockedRequest->amount,
                'description' => 'Pembayaran pengajuan: '.$lockedRequest->title,
                'reference' => $reference,
                'posted_at' => $paidAt,
            ]);

            $lockedRequest->update(['status' => ExpenseRequest::STATUS_PAID]);
            ExpenseRequestHistory::create([
                'expense_request_id' => $lockedRequest->id,
                'actor_id' => $finance->id,
                'action' => 'paid',
                'notes' => $reference ? 'Referensi pembayaran: '.$reference : null,
            ]);

            return $payment;
        });
    }

    /**
     * Membatalkan pembayaran dengan mutasi kredit pembalik tanpa menghapus riwayat.
     */
    public function cancelPayment(ExpensePayment $payment, User $finance, string $reason): CashLedgerEntry
    {
        return DB::transaction(function () use ($payment, $finance, $reason) {
            $lockedPayment = ExpensePayment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->cancelled_at !== null || $lockedPayment->active_expense_request_id === null) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah dibatalkan.',
                ]);
            }

            if (trim($reason) === '') {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Alasan pembatalan wajib diisi.',
                ]);
            }

            // Mengunci pengajuan agar pembayaran ulang menunggu pembatalan selesai.
            $lockedRequest = ExpenseRequest::query()
                ->lockForUpdate()
                ->findOrFail($lockedPayment->expense_request_id);

            if ($lockedRequest->status !== ExpenseRequest::STATUS_PAID) {
                throw ValidationException::withMessages([
                    'payment' => 'Status pengajuan tidak sesuai dengan pembayaran aktif.',
                ]);
            }

            $originalEntry = CashLedgerEntry::query()
                ->lockForUpdate()
                ->where('expense_payment_id', $lockedPayment->id)
                ->firstOrFail();

            if (
                $originalEntry->entry_type !== 'debit'
                || (int) $originalEntry->cash_account_id !== (int) $lockedPayment->cash_account_id
                || (string) $originalEntry->amount !== (string) $lockedPayment->amount
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Data ledger pembayaran tidak sesuai; pembatalan tidak dapat diproses.',
                ]);
            }

            if ($originalEntry->reversalEntry()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'Mutasi pembalik untuk pembayaran ini sudah tercatat.',
                ]);
            }

            // Akun asal dikunci sebelum menulis kredit pembalik ke ledger.
            $lockedAccount = CashAccount::query()
                ->lockForUpdate()
                ->findOrFail($lockedPayment->cash_account_id);

            $cancelledAt = now();
            $reversalEntry = CashLedgerEntry::create([
                'cash_account_id' => $lockedAccount->id,
                'actor_id' => $finance->id,
                'expense_request_id' => $lockedRequest->id,
                'reversal_of_ledger_entry_id' => $originalEntry->id,
                'entry_type' => 'credit',
                'amount' => $lockedPayment->amount,
                'description' => 'Pembatalan pembayaran #'.$lockedPayment->id.': '.trim($reason),
                'reference' => 'REV-PAY-'.$lockedPayment->id,
                'posted_at' => $cancelledAt,
            ]);

            $lockedPayment->update([
                'active_expense_request_id' => null,
                'cancelled_at' => $cancelledAt,
                'cancelled_by' => $finance->id,
                'cancellation_reason' => trim($reason),
            ]);

            // Status approved memungkinkan pembayaran ulang tanpa mengubah riwayat approval.
            $lockedRequest->update(['status' => ExpenseRequest::STATUS_APPROVED]);
            ExpenseRequestHistory::create([
                'expense_request_id' => $lockedRequest->id,
                'actor_id' => $finance->id,
                'action' => 'payment_cancelled',
                'notes' => trim($reason),
            ]);

            return $reversalEntry;
        });
    }

    /**
     * Mencatat penerimaan kas dan kredit ledger dalam satu transaksi database.
     */
    public function recordReceipt(CashAccount $cashAccount, User $finance, string $amount, string $description, ?string $reference): CashReceipt
    {
        return DB::transaction(function () use ($cashAccount, $finance, $amount, $description, $reference) {
            $lockedAccount = CashAccount::query()
                ->lockForUpdate()
                ->findOrFail($cashAccount->id);

            if (!$lockedAccount->is_active) {
                throw ValidationException::withMessages([
                    'cash_account_id' => 'Akun kas atau bank sedang nonaktif.',
                ]);
            }

            $receivedAt = now();
            $receipt = CashReceipt::create([
                'cash_account_id' => $lockedAccount->id,
                'received_by' => $finance->id,
                'amount' => $amount,
                'description' => $description,
                'reference' => $reference,
                'received_at' => $receivedAt,
            ]);

            CashLedgerEntry::create([
                'cash_account_id' => $lockedAccount->id,
                'actor_id' => $finance->id,
                'cash_receipt_id' => $receipt->id,
                'entry_type' => 'credit',
                'amount' => $amount,
                'description' => 'Kas masuk: '.$description,
                'reference' => $reference,
                'posted_at' => $receivedAt,
            ]);

            return $receipt;
        });
    }

    /**
     * Memindahkan saldo dan mencatat debit serta kredit secara atomik.
     */
    public function transfer(CashAccount $source, CashAccount $destination, User $finance, string $amount, ?string $reference, ?string $description): CashTransfer
    {
        if ($source->id === $destination->id) {
            throw ValidationException::withMessages([
                'destination_account_id' => 'Akun sumber dan tujuan harus berbeda.',
            ]);
        }

        return DB::transaction(function () use ($source, $destination, $finance, $amount, $reference, $description) {
            // Mengunci akun berdasarkan urutan ID untuk mengurangi risiko deadlock.
            $accounts = CashAccount::query()
                ->whereIn('id', [$source->id, $destination->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lockedSource = $accounts->get($source->id);
            $lockedDestination = $accounts->get($destination->id);

            if (!$lockedSource || !$lockedDestination) {
                throw ValidationException::withMessages([
                    'source_account_id' => 'Akun sumber atau tujuan tidak ditemukan.',
                ]);
            }

            if (!$lockedSource->is_active || !$lockedDestination->is_active) {
                throw ValidationException::withMessages([
                    'source_account_id' => 'Kedua akun harus berstatus aktif.',
                ]);
            }

            if (!$lockedSource->hasSufficientBalance($amount)) {
                throw ValidationException::withMessages([
                    'amount' => 'Saldo akun sumber tidak mencukupi.',
                ]);
            }

            $transferredAt = now();
            $transfer = CashTransfer::create([
                'source_account_id' => $lockedSource->id,
                'destination_account_id' => $lockedDestination->id,
                'transferred_by' => $finance->id,
                'amount' => $amount,
                'reference' => $reference,
                'description' => $description,
                'transferred_at' => $transferredAt,
            ]);

            CashLedgerEntry::create([
                'cash_account_id' => $lockedSource->id,
                'actor_id' => $finance->id,
                'cash_transfer_id' => $transfer->id,
                'entry_type' => 'debit',
                'amount' => $amount,
                'description' => 'Transfer ke '.$lockedDestination->name,
                'reference' => $reference,
                'posted_at' => $transferredAt,
            ]);

            CashLedgerEntry::create([
                'cash_account_id' => $lockedDestination->id,
                'actor_id' => $finance->id,
                'cash_transfer_id' => $transfer->id,
                'entry_type' => 'credit',
                'amount' => $amount,
                'description' => 'Transfer dari '.$lockedSource->name,
                'reference' => $reference,
                'posted_at' => $transferredAt,
            ]);

            return $transfer;
        });
    }
}
