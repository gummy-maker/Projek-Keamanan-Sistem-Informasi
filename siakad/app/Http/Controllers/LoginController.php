<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    // Proses login pengguna
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Cari akun berdasarkan email
        $user = User::where('email', $credentials['identifier'])
            ->first();

        // Periksa akun dan password
        if (!$user || !Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {

            return back()
                ->withErrors([
                    'identifier' => 'Email atau password salah.',
                ])
                ->onlyInput('identifier');
        }

        // Perbarui session setelah login
        $request->session()->regenerate();

        // Baca role pengguna
        $role = Auth::user()->role;

        // Arahkan berdasarkan role
        switch ($role) {
            case 'super_admin':
                return redirect()->route('superadmin.dashboard');

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'dosen':
                return redirect()->route('dosen.dashboard');

            case 'mahasiswa':
                return redirect()->route('mahasiswa.dashboard');

            default:
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'identifier' => 'Role akun tidak dikenali.',
                    ]);
        }
    }

    // Proses logout
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
