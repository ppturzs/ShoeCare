<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     * Jika sudah login, langsung ke beranda.
     */
    public function showLogin()
    {
        // Jika pelanggan sudah login, jangan tampilkan form login lagi
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('pelanggan')->attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session untuk cegah session fixation attack
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju sebelum login,
            // fallback ke beranda (landing page), BUKAN user.dashboard
            return redirect()->intended(route('beranda'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email'); // jangan kembalikan password ke form
    }

    public function showRegister()
    {
        // Jika sudah login, redirect ke beranda
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:pelanggan,email',
            'password' => 'required|min:6|confirmed',
            'no_telp'  => 'nullable|string|max:15',
            'alamat'   => 'nullable|string',
        ]);

        $pelanggan = Pelanggan::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'no_telp'  => $request->no_telp,
            'alamat'   => $request->alamat,
        ]);

        Auth::guard('pelanggan')->login($pelanggan);

        // Setelah register, arahkan ke beranda (landing page)
        // bukan langsung ke dashboard
        return redirect()->route('beranda');
    }

    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();

        // Hapus session & regenerate token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Setelah logout, kembali ke landing page
        return redirect()->route('beranda');
    }
}