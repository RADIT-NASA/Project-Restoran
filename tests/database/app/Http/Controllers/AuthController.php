<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login dengan validasi spesifik
    public function login(Request $request)
    {
        // Validasi input dari form (role sudah dihapus)
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Cek apakah username ada di database
        $user = User::where('username', $request->username)->first();

        // Validasi 1: Username tidak ditemukan
        if (!$user) {
            return back()->withErrors([
                'username' => 'Username tidak ditemukan!',
            ])->onlyInput('username');
        }

        // Validasi 2: Password salah
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password salah!',
            ])->onlyInput('username');
        }

        // Semua validasi lolos, login user
        Auth::login($user);
        $request->session()->regenerate();

        // Redirect sesuai role yang ada di database
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } else {
            return redirect()->intended('/');
        }
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|unique:users,username|min:3|max:50',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,customer'
        ], [
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'username.min' => 'Username minimal 3 karakter',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'role.required' => 'Pilih role terlebih dahulu'
        ]);

        // Buat user baru
        User::create([
            'name' => $request->username,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        // Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // =========================
    // 👤 GUEST LOGIN METHOD
    // =========================
    // Proses login sebagai guest
    public function guestLogin()
    {
        // Set session bahwa ini adalah guest
        session(['guest_mode' => true]);
        
        // Redirect ke halaman beranda untuk guest
        return redirect('/');
    }
}