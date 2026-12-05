<?php

namespace App\Http\Controllers\Approver;

use App\Http\Controllers\Controller;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExpenseApprovalController extends Controller
{
    /**
     * Menampilkan daftar pengajuan yang menunggu keputusan approver.
     */
    public function index()
    {
        $requests = ExpenseRequest::with(['requester', 'category', 'division'])
            ->where('status', ExpenseRequest::STATUS_PENDING)
            ->latest('submitted_at')
            ->paginate(10);

        return view('approver.requests.index', compact('requests'));
    }

    /**
     * Menampilkan rincian dan riwayat satu pengajuan.
     */
    public function show(ExpenseRequest $expenseRequest)
    {
        $expenseRequest->load(['requester', 'category', 'division', 'histories.actor']);

        return view('approver.requests.show', compact('expenseRequest'));
    }

    /**
     * Menyetujui pengajuan yang masih menunggu keputusan.
     */
    public function approve(Request $request, ExpenseRequest $expenseRequest, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->decide($request, $expenseRequest, 'approved', $validated['notes'] ?? null, $auditLogger);

        return redirect()
            ->route('approver.requests.index')
            ->with('success', 'Pengajuan berhasil disetujui.');
    }

    /**
     * Menolak pengajuan dengan alasan yang tercatat pada riwayat.
     */
    public function reject(Request $request, ExpenseRequest $expenseRequest, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $this->decide($request, $expenseRequest, ExpenseRequest::STATUS_REJECTED, $validated['notes'], $auditLogger);

        return redirect()
            ->route('approver.requests.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }

    /**
     * Mengembalikan pengajuan kepada pemohon untuk diperbaiki.
     */
    public function returnForRevision(Request $request, ExpenseRequest $expenseRequest, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'notes.required' => 'Catatan revisi wajib diisi.',
        ]);

        $this->decide($request, $expenseRequest, ExpenseRequest::STATUS_REVISION_REQUESTED, $validated['notes'], $auditLogger);

        return redirect()
            ->route('approver.requests.index')
            ->with('success', 'Pengajuan dikembalikan kepada pemohon untuk direvisi.');
    }

    /**
     * Mengubah status dan menyimpan riwayat keputusan dalam satu transaksi.
     */
    private function decide(
        Request $request,
        ExpenseRequest $expenseRequest,
        string $status,
        ?string $notes,
        AuditLogger $auditLogger
    ): void
    {
        DB::transaction(function () use ($expenseRequest, $status, $notes) {
            $lockedRequest = ExpenseRequest::query()
                ->lockForUpdate()
                ->findOrFail($expenseRequest->id);

            if ($lockedRequest->status !== ExpenseRequest::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'expense_request' => 'Pengajuan ini tidak lagi menunggu keputusan.',
                ]);
            }

            $lockedRequest->update(['status' => $status]);
            ExpenseRequestHistory::create([
                'expense_request_id' => $lockedRequest->id,
                'actor_id' => auth()->id(),
                'action' => $status === ExpenseRequest::STATUS_REVISION_REQUESTED ? 'returned' : $status,
                'notes' => $notes,
            ]);
        });

        $activity = match ($status) {
            ExpenseRequest::STATUS_APPROVED => 'expense_request.approved',
            ExpenseRequest::STATUS_REJECTED => 'expense_request.rejected',
            ExpenseRequest::STATUS_REVISION_REQUESTED => 'expense_request.returned',
        };
        $description = "Pengajuan pengeluaran #{$expenseRequest->id} senilai Rp {$expenseRequest->amount} ";
        $description .= match ($status) {
            ExpenseRequest::STATUS_APPROVED => 'disetujui.',
            ExpenseRequest::STATUS_REJECTED => 'ditolak.',
            ExpenseRequest::STATUS_REVISION_REQUESTED => 'dikembalikan untuk revisi.',
        };
        $auditLogger->log($request->user(), $activity, $description, $request->ip());
    }
}
