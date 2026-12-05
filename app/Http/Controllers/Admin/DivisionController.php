<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    /**
     * Menampilkan seluruh data divisi.
     */
    public function index(Request $request)
    {
        // Memvalidasi parameter pencarian.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // Mengambil data divisi beserta jumlah pengguna sesuai pencarian.
        $divisions = Division::withCount('users')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.divisions.index', compact('divisions', 'filters'));
    }

    /**
     * Menampilkan formulir tambah divisi.
     */
    public function create()
    {
        return view('admin.divisions.create');
    }

    /**
     * Menyimpan divisi baru ke database.
     */
    public function store(Request $request, AuditLogger $auditLogger)
    {
        // Memvalidasi data yang dikirim melalui formulir.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:divisions,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama divisi wajib diisi.',
            'name.unique' => 'Nama divisi sudah digunakan.',
            'name.max' => 'Nama divisi maksimal 100 karakter.',
        ]);

        // Menyimpan data divisi baru.
        $division = Division::create($validated);
        $auditLogger->log($request->user(), 'division.created', "Divisi '{$division->name}' ditambahkan.", $request->ip());

        // Kembali ke daftar divisi dengan pesan berhasil.
        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Data divisi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit divisi.
     */
    public function edit(Division $division)
    {
        return view('admin.divisions.edit', compact('division'));
    }

    /**
     * Memperbarui data divisi di database.
     */
    public function update(Request $request, Division $division, AuditLogger $auditLogger)
    {
        // Memvalidasi data dan mengabaikan nama divisi milik data ini.
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('divisions', 'name')->ignore($division->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama divisi wajib diisi.',
            'name.unique' => 'Nama divisi sudah digunakan.',
            'name.max' => 'Nama divisi maksimal 100 karakter.',
        ]);

        // Memperbarui data divisi.
        $division->update($validated);
        $auditLogger->log($request->user(), 'division.updated', "Divisi '{$division->name}' diperbarui.", $request->ip());

        // Kembali ke daftar divisi dengan pesan berhasil.
        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Data divisi berhasil diperbarui.');
    }

    /**
     * Menghapus data divisi dari database.
     */
    public function destroy(Division $division, Request $request, AuditLogger $auditLogger)
    {
        // Periksa apakah masih ada pengguna yang menggunakan divisi ini.
        if ($division->users()->exists()) {
            return redirect()
                ->route('admin.divisions.index')
                ->with('error', 'Divisi tidak dapat dihapus karena masih digunakan oleh pengguna.');
        }

        // Hapus data divisi jika tidak digunakan.
        $name = $division->name;
        $division->delete();
        $auditLogger->log($request->user(), 'division.deleted', "Divisi '{$name}' dihapus.", $request->ip());

        // Kembali ke daftar divisi dengan pesan berhasil.
        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Data divisi berhasil dihapus.');
    }
}