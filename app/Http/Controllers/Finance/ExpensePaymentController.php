<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Models\ExpensePayment;
use App\Models\ExpenseRequest;
use App\Services\CashTransactionService;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class ExpensePaymentController extends Controller
{
    /**
     * Menampilkan pengajuan yang disetujui dan riwayat pembayaran.
     */
    public function index()
    {
        $requests = ExpenseRequest::with(['requester', 'category'])
            ->withCount('payments')
            ->where('status', ExpenseRequest::STATUS_APPROVED)
            ->whereDoesntHave('payment')
            ->latest('submitted_at')
            ->paginate(10);

        $accounts = CashAccount::where('is_active', true)->orderBy('name')->get();
        $payments = ExpensePayment::with(['expenseRequest', 'cashAccount', 'cancellationActor'])
            ->latest('paid_at')
            ->paginate(10, ['*'], 'payment_page');

        return view('finance.payments.index', compact('requests', 'accounts', 'payments'));
    }

    /**
     * Memvalidasi akun dan membuat pembayaran serta ledger secara atomik.
     */
    public function store(
        Request $request,
        ExpenseRequest $expenseRequest,
        CashTransactionService $transactions,
        AuditLogger $auditLogger
    )
    {
        $validated = $request->validate([
            'cash_account_id' => ['required', 'integer', 'exists:cash_accounts,id'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $payment = $transactions->payApprovedRequest(
            $expenseRequest,
            CashAccount::findOrFail($validated['cash_account_id']),
            $request->user(),
            $validated['reference'] ?? null
        );
        $auditLogger->log(
            $request->user(),
            'expense_payment.paid',
            "Pembayaran #{$payment->id} untuk pengajuan #{$expenseRequest->id} senilai Rp {$payment->amount} dari akun '{$payment->cashAccount->name}' dicatat.",
            $request->ip()
        );

        return redirect()
            ->route('finance.payments.index')
            ->with('success', 'Pembayaran berhasil dicatat pada cash ledger.');
    }

    /**
     * Memvalidasi alasan dan membatalkan pembayaran melalui mutasi pembalik.
     */
    public function cancel(
        Request $request,
        ExpensePayment $expensePayment,
        CashTransactionService $transactions,
        AuditLogger $auditLogger
    )
    {
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:2000'],
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $transactions->cancelPayment(
            $expensePayment,
            $request->user(),
            $validated['cancellation_reason']
        );
        $auditLogger->log(
            $request->user(),
            'expense_payment.cancelled',
            "Pembayaran #{$expensePayment->id} untuk pengajuan #{$expensePayment->expense_request_id} senilai Rp {$expensePayment->amount} dibatalkan.",
            $request->ip()
        );

        return redirect()
            ->route('finance.payments.index')
            ->with('success', 'Pembayaran dibatalkan dan mutasi pembalik dicatat pada cash ledger.');
    }
}
