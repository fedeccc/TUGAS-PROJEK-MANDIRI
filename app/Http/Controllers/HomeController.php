<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama berdasarkan role pengguna
     * 
     * FUNGSI: Menampilkan halaman home dengan konten berbeda untuk setiap role
     * CARA AKSES: GET /home
     */
    public function index(Request $request)
    {
        // Handle toggle untuk produk yang dihapus (trashed)
        // Cek apakah ada parameter 'trashed=1' di URL
        $showTrashed = $request->has('trashed') && $request->trashed == 1;

        // Ambil data user yang sedang login
        $user = $request->user();
        
        // Jika tidak ada user login, redirect ke halaman login
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Ambil role user (admin, petugas, user)
        $role = $user->role;

        // MENGAMBIL DATA PRODUK BERDASARKAN ROLE:
        // =========================================
        if ($role === 'admin') {
            // Admin dapat melihat semua produk, termasuk yang sudah dihapus
            $products = $showTrashed 
                ? Product::onlyTrashed()->paginate(12) // Hanya yang dihapus
                : Product::paginate(12); // Semua produk aktif
        } elseif ($role === 'petugas') {
            // Petugas hanya dapat melihat produk aktif
            $products = Product::paginate(12);
        } else {
            // User biasa hanya dapat melihat produk aktif
            $products = Product::paginate(12);
        }

        // PESAN SELAMAT DATANG BERDASARKAN ROLE:
        // ========================================
        $welcomeMessage = match($role) {
            'admin' => 'Selamat datang di Dashboard Admin TokoLaptop! Kelola sistem dengan bijak.',
            'petugas' => 'Selamat datang di Dashboard Petugas! Bantu pelanggan dengan baik.',
            'user' => 'Selamat berbelanja di TokoLaptop! Temukan laptop impian Anda.',
            default => 'Selamat datang di TokoLaptop!'
        };

        // FITUR-FITUR BERDASARKAN ROLE:
        // ==============================
        $features = match($role) {
            'admin' => [
                ['icon' => '', 'title' => 'Kelola Sistem', 'desc' => 'Pantau dan kelola seluruh sistem toko'],
                ['icon' => '', 'title' => 'Laporan Penjualan', 'desc' => 'Analisis performa dan laporan keuangan'],
                ['icon' => '', 'title' => 'Manajemen User', 'desc' => 'Kelola akun admin, petugas, dan pelanggan']
            ],
            'petugas' => [
                ['icon' => '', 'title' => 'Kelola Pesanan', 'desc' => 'Proses dan pantau pesanan pelanggan'],
                ['icon' => '', 'title' => 'Stok Inventory', 'desc' => 'Update dan pantau stok produk'],
                ['icon' => '', 'title' => 'Layanan Pelanggan', 'desc' => 'Bantu pelanggan dengan cepat dan ramah']
            ],
            'user' => [
                ['icon' => '', 'title' => 'Belanja Mudah', 'desc' => 'Temukan dan beli laptop favorit Anda'],
                ['icon' => '', 'title' => 'Produk Berkualitas', 'desc' => 'Koleksi laptop terbaik dari brand terpercaya'],
                ['icon' => '', 'title' => 'Pengiriman Cepat', 'desc' => 'Gratis ongkir untuk pembelian tertentu']
            ],
            default => [] // Jika tidak ada role yang cocok
        };

        // MENGIRIM DATA KE VIEW:
        // ======================
        // compact(): Mengirim semua variabel ke view 'home'
        // Variabel yang dikirim:
        // 1. $products - Data produk
        // 2. $welcomeMessage - Pesan selamat datang
        // 3. $features - Fitur berdasarkan role
        // 4. $role - Role pengguna
        // 5. $showTrashed - Status apakah menampilkan produk terhapus
        return view('home', compact('products', 'welcomeMessage', 'features', 'role', 'showTrashed'));
    }
}