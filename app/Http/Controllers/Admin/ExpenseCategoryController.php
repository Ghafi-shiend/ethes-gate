<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use App\Models\ExpenseRequest;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
{
    /**
     * Menampilkan, mencari, dan membatasi daftar kategori per halaman.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $categories = ExpenseCategory::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.expense-categories.index', compact('categories', 'filters'));
    }

    /**
     * Menampilkan formulir penambahan kategori.
     */
    public function create()
    {
        return view('admin.expense-categories.create');
    }

    /**
     * Memvalidasi dan menyimpan kategori baru.
     */
    public function store(Request $request, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:expense_categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $expenseCategory = ExpenseCategory::create($validated);
        $auditLogger->log(
            $request->user(),
            'expense_category.created',
            "Kategori pengeluaran '{$expenseCategory->name}' ditambahkan.",
            $request->ip()
        );

        return redirect()
            ->route('admin.expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir perubahan kategori.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('admin.expense-categories.edit', compact('expenseCategory'));
    }

    /**
     * Memvalidasi dan memperbarui kategori.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory, AuditLogger $auditLogger)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expense_categories', 'name')->ignore($expenseCategory->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $expenseCategory->update($validated);
        $auditLogger->log(
            $request->user(),
            'expense_category.updated',
            "Kategori pengeluaran '{$expenseCategory->name}' diperbarui.",
            $request->ip()
        );

        return redirect()
            ->route('admin.expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil diperbarui.');
    }

    /**
     * Menghapus kategori yang dipilih.
     */
    public function destroy(ExpenseCategory $expenseCategory, Request $request, AuditLogger $auditLogger)
    {
        $deleted = DB::transaction(function () use ($expenseCategory) {
            $lockedCategory = ExpenseCategory::query()
                ->lockForUpdate()
                ->findOrFail($expenseCategory->id);

            // Kategori yang digunakan pengajuan harus tetap tersedia untuk riwayat.
            if (ExpenseRequest::where('expense_category_id', $lockedCategory->id)->exists()) {
                return false;
            }

            $lockedCategory->delete();

            return true;
        });

        if (!$deleted) {
            return redirect()
                ->route('admin.expense-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan oleh pengajuan.');
        }

        $auditLogger->log(
            $request->user(),
            'expense_category.deleted',
            "Kategori pengeluaran '{$expenseCategory->name}' dihapus.",
            $request->ip()
        );

        return redirect()
            ->route('admin.expense-categories.index')
            ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
