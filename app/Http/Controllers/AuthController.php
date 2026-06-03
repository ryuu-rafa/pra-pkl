<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        // Tampilkan form login (GET /login)
        // View 'auth.login' berisi form email + password yang akan dikirim ke method login()
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba autentikasi menggunakan email + password.
        // Auth::attempt() akan mengecek tabel users/authenticatable model (di sini `peminjam`).
        if (Auth::attempt($credentials)) {
            // Regenerate session untuk mencegah session fixation attack
            $request->session()->regenerate();
            // Redirect berbeda tergantung role: admin ke dashboard, user ke daftar peminjaman
            $redirectUrl = Auth::user()->role === 'admin' ? '/dashboard' : route('peminjaman.index');
            return redirect()->intended($redirectUrl);
        }

        // Jika autentikasi gagal, kembalikan ke form login dengan error message
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
