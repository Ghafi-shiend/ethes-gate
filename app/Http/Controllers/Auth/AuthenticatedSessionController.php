<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login ETHES GATE.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Memvalidasi email dan password pengguna.
        $request->authenticate();

        // Memperbarui session untuk keamanan setelah login.
        $request->session()->regenerate();

        // Mengambil data pengguna yang sedang login.
        $user = Auth::user();

        // Mengarahkan pengguna berdasarkan role masing-masing.
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'pemohon':
                return redirect()->route('pemohon.dashboard');

            case 'approver':
                return redirect()->route('approver.dashboard');

            case 'finance':
                return redirect()->route('finance.dashboard');

            default:
                // Logout jika pengguna memiliki role yang tidak dikenali.
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Role pengguna tidak valid.',
                    ]);
        }
    }

    /**
     * Memproses logout pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Mengakhiri sesi autentikasi pengguna.
        Auth::guard('web')->logout();

        // Menghapus session lama dan membuat token baru.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}