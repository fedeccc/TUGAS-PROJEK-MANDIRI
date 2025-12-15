<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Model User untuk membuat akun baru
use Illuminate\Support\Facades\Auth; // Fitur bawaan Laravel untuk urusan Login/Logout
use Illuminate\Support\Facades\Hash; // Fitur untuk mengacak (enkripsi) password

class AuthController extends Controller
{
    // =================================================================
    // 1. HALAMAN LOGIN
    // =================================================================
    public function loginForm()
    {
        // Menampilkan file view: resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // =================================================================
    // 2. PROSES LOGIN (LOGIC)
    // Dosen: "Gimana cara Laravel ngecek passwordnya benar atau salah?"
    // Jawab: "Pakai Auth::attempt(), Pak. Dia otomatis mencocokkan hash password."
    // =================================================================
    public function login(Request $request)
    {
        // Validasi: Pastikan email formatnya benar dan password tidak kosong
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Ambil hanya email dan password dari inputan form
        $credentials = $request->only('email', 'password');

        // Auth::attempt berfungsi:
        // 1. Cari user berdasarkan email.
        // 2. Kalau ketemu, password inputan di-hash dan dicocokkan dengan password di database.
        // 3. Kalau cocok, return true (Login Berhasil).
        if (Auth::attempt($credentials)) {
            
            // PENTING: Mencegah serangan "Session Fixation"
            // Dosen: "Kenapa harus regenerate session?"
            // Jawab: "Supaya ID sesi pengguna diganti dengan yang baru saat login, 
            // jadi hacker tidak bisa membajak sesi lama, Pak."
            $request->session()->regenerate();

            // Arahkan ke halaman Home dengan pesan sukses
            return redirect()->route('home')
                ->with('success', 'Login berhasil!');
        }

        // Kalau login gagal (Email gak ada atau Password salah)
        // Kembalikan ke halaman login, bawa pesan error, dan isi ulang kolom email (biar gak ngetik ulang)
        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    // =================================================================
    // 3. HALAMAN REGISTER
    // =================================================================
    public function registerForm()
    {
        // Menampilkan file view: resources/views/auth/register.blade.php
        return view('auth.register');
    }

    // =================================================================
    // 4. PROSES REGISTER
    // Dosen: "Kenapa password harus di-Hash::make?"
    // Jawab: "Supaya aman, Pak. Kalau database bocor, password asli user tidak terbaca."
    // =================================================================
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            // unique:users,email -> Cek di tabel users, email ini sudah ada belum?
            'email' => 'required|email|unique:users,email',
            // confirmed -> Cek apakah input 'password' sama dengan input 'password_confirmation'
            'password' => 'required|min:6|confirmed',
        ]);

        // Simpan data user baru ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            // ENKRIPSI PASSWORD (Wajib!)
            // Mengubah 'rahasia123' menjadi string acak '$2y$10$...'
            'password' => Hash::make($request->password),
        ]);

        // Auto Login: Setelah daftar, langsung otomatis login (biar user gak repot login lagi)
        Auth::login($user);
        
        // Regenerate session untuk keamanan setelah auto-login
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat!');
    }

    // =================================================================
    // 5. PROSES LOGOUT
    // Dosen: "Apa bedanya logout sama invalidate?"
    // Jawab: "Logout itu memutus user, invalidate itu menghapus data sesinya biar bersih total."
    // =================================================================
    public function logout(Request $request)
    {
        // 1. Hapus status otentikasi (User dianggap tidak login lagi)
        Auth::logout();

        // 2. Invalidate Session: Menghapus semua data sesi user saat ini (bersih-bersih)
        $request->session()->invalidate();

        // 3. Regenerate Token: Membuat ulang CSRF token baru 
        // (Mencegah form lama dipakai lagi setelah logout)
        $request->session()->regenerateToken();

        // Kembalikan ke halaman login
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}