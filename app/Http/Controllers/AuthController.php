<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengguna;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Coba login dengan username atau email
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        // Cek apakah user aktif
        $pengguna = Pengguna::where('username', $request->username)
                            ->orWhere('email', $request->username)
                            ->first();

        if (!$pengguna) {
            return back()->withInput($request->only('username'))
                         ->with('error', 'Username atau password salah.');
        }

        if (!$pengguna->is_aktif) {
            return back()->withInput($request->only('username'))
                         ->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        // Attempt auth by username
        $attempt = Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->boolean('remember'));

        // Jika gagal, coba dengan email
        if (!$attempt) {
            $attempt = Auth::attempt(['email' => $request->username, 'password' => $request->password], $request->boolean('remember'));
        }

        if ($attempt) {
            $request->session()->regenerate();

            // Update last_login
            Auth::user()->update(['last_login' => now()]);

            return redirect()->intended(route('dashboard'))
                             ->with('success', 'Selamat datang, ' . Auth::user()->nama_lengkap . '!');
        }

        return back()->withInput($request->only('username'))
                     ->with('error', 'Username atau password salah.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah berhasil keluar.');
    }
}
