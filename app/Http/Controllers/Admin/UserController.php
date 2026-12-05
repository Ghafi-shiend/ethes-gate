<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Division;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan seluruh data pengguna.
     */
    public function index(Request $request)
    {
        // Memvalidasi parameter pencarian dan filter yang dipilih.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'pemohon', 'approver', 'finance'])],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
        ]);

        // Mengambil data pengguna beserta divisi sesuai filter.
        $users = User::with('divisionData')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['division_id'] ?? null, fn ($query, $divisionId) => $query->where('division_id', $divisionId))
            ->latest()
            ->paginate(10);

        // Mempertahankan parameter filter saat berpindah halaman.
        $users->withQueryString();

        // Menyediakan pilihan divisi untuk filter.
        $divisions = Division::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'divisions', 'filters'));
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create()
    {
        // Mengambil seluruh divisi untuk pilihan formulir.
        $divisions = Division::orderBy('name')->get();

        return view('admin.users.create', compact('divisions'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request, AuditLogger $auditLogger)
    {
        // Memvalidasi data pengguna yang dikirim.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in(['admin', 'pemohon', 'approver', 'finance']),
            ],
            'division_id' => [
                'nullable',
                'exists:divisions,id',
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'division_id.exists' => 'Divisi yang dipilih tidak valid.',
        ]);

        // Membuat akun pengguna baru.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'division_id' => $validated['division_id'] ?? null,

            // Kolom division lama tidak digunakan lagi.
            'division' => null,
        ]);
        $auditLogger->log(
            $request->user(),
            'user.created',
            "Pengguna '{$user->name}' dengan peran '{$user->role}' ditambahkan.",
            $request->ip()
        );

        // Kembali ke daftar pengguna.
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit pengguna.
     */
    public function edit(User $user)
    {
        // Mengambil daftar divisi untuk pilihan formulir.
        $divisions = Division::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'divisions'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user, AuditLogger $auditLogger)
    {
        // Memvalidasi data yang akan diperbarui.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in(['admin', 'pemohon', 'approver', 'finance']),
            ],
            'division_id' => [
                'nullable',
                'exists:divisions,id',
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'division_id.exists' => 'Divisi yang dipilih tidak valid.',
        ]);

        // Menyiapkan data yang akan diperbarui.
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'division_id' => $validated['division_id'] ?? null,
            'division' => null,
        ];

        // Password hanya diperbarui jika kolom diisi.
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Menyimpan perubahan pengguna.
        $user->update($data);
        $auditLogger->log(
            $request->user(),
            'user.updated',
            "Data pengguna '{$user->name}' dengan peran '{$user->role}' diperbarui.",
            $request->ip()
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(User $user, Request $request, AuditLogger $auditLogger)
    {
        // Admin tidak boleh menghapus akun yang sedang digunakan.
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Menghitung jumlah Admin yang masih tersedia.
        $adminCount = User::where('role', 'admin')->count();

        // Mencegah penghapusan Admin terakhir.
        if ($user->role === 'admin' && $adminCount <= 1) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        // Menghapus akun pengguna.
        $name = $user->name;
        $role = $user->role;
        $user->delete();
        $auditLogger->log(
            $request->user(),
            'user.deleted',
            "Pengguna '{$name}' dengan peran '{$role}' dihapus.",
            $request->ip()
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}