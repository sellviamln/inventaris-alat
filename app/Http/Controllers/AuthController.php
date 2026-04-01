<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LogAktivitasController;

class AuthController extends Controller
{
    // Halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Proses login
    public function login_proses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // ✅ Simpan log login, pastikan userId ada
            LogAktivitasController::simpan(
                $user->name . ' berhasil login', 
                $user->id
            );

            // Arahkan sesuai role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'petugas':
                    return redirect()->route('petugas.dashboard');
                case 'peminjam':
                    return redirect()->route('peminjam.dashboard');
                default:
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->withErrors([
                        'role' => 'Role tidak dikenali!',
                    ]);
            }
        }

        // Login gagal
        return back()->withErrors([
            'login_error' => 'Email atau password salah!',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $userName = Auth::user()->name;

            // ✅ Kirim userId agar log tersimpan dengan benar
            LogAktivitasController::simpan(
                $userName . ' logout dari sistem',
                $userId
            );
        }

        // Logout user & bersihkan session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}