<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestHistory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseRequestController extends Controller
{
    /**
     * Menampilkan pengajuan milik pemohon yang sedang login.
     */
    public function index()
    {
        $requests = ExpenseRequest::with(['category', 'payment'])
            ->where('requester_id', auth()->id())
            ->latest('submitted_at')
            ->paginate(10);

        return view('pemohon.requests.index', compact('requests'));
    }

    /**
     * Menampilkan formulir pengajuan baru.
     */
    public function create()
    {
        $categories = ExpenseCategory::orderBy('name')->get();

        return view('pemohon.requests.create', compact('categories'));
    }

    /**
     * Memvalidasi dan menyimpan pengajuan beserta riwayat awal.
     */
    public function store(Request $request, AuditLogger $auditLogger)
    {
        $validated = $this->validatedData($request);

        $expenseRequest = DB::transaction(function () use ($validated) {
            // Mengunci kategori agar tidak dihapus saat pengajuan sedang dibuat.
            ExpenseCategory::query()
                ->lockForUpdate()
                ->findOrFail($validated['expense_category_id']);

            $expenseRequest = ExpenseRequest::create([
                'requester_id' => auth()->id(),
                'division_id' => auth()->user()->division_id,
                'expense_category_id' => $validated['expense_category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'status' => ExpenseRequest::STATUS_PENDING,
                'submitted_at' => now(),
            ]);

            ExpenseRequestHistory::create([
                'expense_request_id' => $expenseRequest->id,
                'actor_id' => auth()->id(),
                'action' => 'submitted',
                'notes' => 'Pengajuan dibuat.',
            ]);

            return $expenseRequest;
        });
        $auditLogger->log(
            $request->user(),
            'expense_request.submitted',
            "Pengajuan pengeluaran #{$expenseRequest->id} senilai Rp {$expenseRequest->amount} dikirim.",
            $request->ip()
        );

        return redirect()
            ->route('pemohon.requests.index')
            ->with('success', 'Pengajuan berhasil dikirim untuk persetujuan.');
    }

    /**
     * Menampilkan rincian dan riwayat pengajuan milik pemohon.
     */
    public function show(ExpenseRequest $expenseRequest)
    {
        $expenseRequest = $this->ownedRequest($expenseRequest)
            ->load(['category', 'division', 'payment.cashAccount', 'histories.actor']);

        return view('pemohon.requests.show', compact('expenseRequest'));
    }

    /**
     * Menampilkan formulir revisi untuk pengajuan yang dikembalikan.
     */
    public function edit(ExpenseRequest $expenseRequest)
    {
        $expenseRequest = $this->ownedRequest($expenseRequest);
        abort_unless($expenseRequest->status === ExpenseRequest::STATUS_REVISION_REQUESTED, 403);

        $categories = ExpenseCategory::orderBy('name')->get();

        return view('pemohon.requests.edit', compact('expenseRequest', 'categories'));
    }

    /**
     * Menyimpan revisi dan mengembalikan pengajuan ke antrean approval.
     */
    public function update(Request $request, ExpenseRequest $expenseRequest)
    {
        $validated = $this->validatedData($request);

        DB::transaction(function () use ($validated, $expenseRequest) {
            $lockedRequest = ExpenseRequest::query()
                ->where('requester_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($expenseRequest->id);

            abort_unless($lockedRequest->status === ExpenseRequest::STATUS_REVISION_REQUESTED, 403);

            // Mengunci kategori terpilih sebelum menyimpan revisi.
            ExpenseCategory::query()
                ->lockForUpdate()
                ->findOrFail($validated['expense_category_id']);

            $lockedRequest->update([
                'expense_category_id' => $validated['expense_category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'status' => ExpenseRequest::STATUS_PENDING,
                'submitted_at' => now(),
            ]);

            ExpenseRequestHistory::create([
                'expense_request_id' => $lockedRequest->id,
                'actor_id' => auth()->id(),
                'action' => 'resubmitted',
                'notes' => 'Pengajuan diperbarui dan dikirim kembali.',
            ]);
        });

        return redirect()
            ->route('pemohon.requests.index')
            ->with('success', 'Revisi berhasil dikirim kembali untuk persetujuan.');
    }

    /**
     * Memastikan pemohon hanya dapat membuka pengajuan miliknya sendiri.
     */
    private function ownedRequest(ExpenseRequest $expenseRequest): ExpenseRequest
    {
        abort_unless($expenseRequest->requester_id === auth()->id(), 403);

        return $expenseRequest;
    }

    /**
     * Memvalidasi kolom pengajuan yang dapat diisi pemohon.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
        ], [
            'expense_category_id.required' => 'Kategori pengeluaran wajib dipilih.',
            'title.required' => 'Judul pengajuan wajib diisi.',
            'description.required' => 'Deskripsi pengajuan wajib diisi.',
            'amount.required' => 'Jumlah pengajuan wajib diisi.',
            'amount.min' => 'Jumlah pengajuan harus lebih besar dari nol.',
        ]);
    }
}
