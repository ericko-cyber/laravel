<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLoginForm()
    {
        return view('login'); // Sesuaikan dengan lokasi Blade login-mu
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // Query manual ke PostgreSQL
        $user = DB::connection('pgsql')
                  ->table('users')
                  ->where('username', $username)
                  ->where('password', $password) // plaintext
                  ->first();

        if ($user) {
            // Login sukses, bisa redirect ke dashboard
            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau password salah')->withInput();
    }


    // Halaman dashboard
    public function dashboard()
    {
        return view('dashboard'); // Buat Blade dashboard.blade.php
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form')->with('success', 'Berhasil logout');
    }
}
