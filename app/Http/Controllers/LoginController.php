<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login'); // memanggil view auth/login.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input form login
        $request->validate([
            'email' => 'required|email', // email wajib diisi dan format valid
            'password' => 'required'     // password wajib diisi
        ]);

        // Ambil hanya field email dan password dari request
        $credentials = $request->only('email', 'password');

        // Coba login dengan Auth
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // regenerasi session agar aman dari session fixation

            $role = Auth::user()->role; // ambil role user yang login

            // Redirect sesuai role
            if ($role === 'dokter') {
                return redirect()->route('doctor.dashboard'); // jika dokter, ke dashboard dokter
            }

            if ($role === 'resepsionis') {
                return redirect()->route('resepsionist.dashboard'); // jika resepsionis, ke dashboard resepsionis
            }

            return redirect('/'); // default redirect jika role lain
        }

        // Jika login gagal
        return back()
            ->with('error', 'Email atau password salah') // kirim pesan error
            ->withInput(); // biar input email tetap muncul di form
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout(); // logout user

        $request->session()->invalidate(); // hapus session lama
        $request->session()->regenerateToken(); // regenerasi CSRF token

        return redirect('/login')->with('success', 'Berhasil logout'); // redirect ke login
    }
}
