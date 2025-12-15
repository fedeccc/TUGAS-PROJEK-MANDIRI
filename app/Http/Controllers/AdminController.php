<?php

namespace App\Http\Controllers;

// =================================================================
// BAGIAN IMPORT (MENGHUBUNGKAN KODE LAIN)
// =================================================================
// Kita panggil Model agar Controller ini bisa akses Database
use App\Models\User;         // Nyambung ke tabel 'users'
use App\Models\Product;      // Nyambung ke tabel 'products'
use App\Models\Transaction;  // Nyambung ke tabel 'transactions'
use App\Exports\SalesExport; // Logika khusus untuk export Excel
use Illuminate\Http\Request; // Untuk menangkap inputan Form dari View
use Illuminate\Support\Facades\DB;   // Untuk query SQL manual (Raw Query)
use Illuminate\Support\Facades\Auth; // Untuk cek siapa user yang login
use Maatwebsite\Excel\Facades\Excel; // Library pihak ketiga untuk Excel

class AdminController extends Controller
{
    // =================================================================
    // 1. DASHBOARD
    // =================================================================
    public function dashboard()
    {
        // --- Statistik Utama (Kartu Atas) ---
        // CARA PAKAI: Controller ini menerima request dari route '/dashboard'
        // FUNGSI: Mengambil data statistik dari database untuk ditampilkan di dashboard
        // PROSES: 
        // 1. Query ke database menggunakan Model
        // 2. Olah data sesuai kebutuhan
        // 3. Kirim data ke view
        $totalSales = Transaction::sum('total_price');
        $totalTransactions = Transaction::count();
        $totalUsers = User::count();
        $totalProducts = Product::count();

        // --- Grafik Penjualan Bulanan ---
        // CONTOH QUERY: 
        // SELECT MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_price) as total
        // FROM transactions
        // GROUP BY year, month
        // ORDER BY year DESC, month DESC
        // LIMIT 12
        $monthlySales = Transaction::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(total_price) as total')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->take(12)
        ->get();

        // Mapping angka bulan ke nama bulan (1 => Jan, 2 => Feb)
        $monthlyLabels = $monthlySales->map(function($sale) {
            return date('M', mktime(0, 0, 0, $sale->month, 1));
        });

        // --- Tabel Transaksi Terbaru ---
        // WITH(): Eager Loading - mencegah N+1 query problem
        // Tanpa with(): setiap transaksi akan query user & product terpisah (inefisien)
        $recentTransactions = Transaction::with(['user', 'product'])
            ->latest()
            ->take(10)
            ->get();

        // --- Produk Terlaris ---
        // CARA KERJA: Hitung berapa kali produk muncul di tabel transaksi
        $topProducts = Product::withCount('transactions')
            ->orderBy('transactions_count', 'desc')
            ->take(5)
            ->get();

        // --- Grafik 30 Hari Terakhir ---
        $marketSales = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total'),
            DB::raw('COUNT(*) as transaction_count')
        )
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $marketLabels = $marketSales->map(function($sale) {
            return date('d/m', strtotime($sale->date));
        });

        // --- Pola Pembelian Per Jam ---
        $purchasePatterns = Transaction::select(
            DB::raw('HOUR(created_at) as hour'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_price) as total')
        )
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

        // --- Penjualan Per Kategori ---
        // JOIN TABLE: transactions + products untuk dapatkan kategori
        $salesByCategory = Transaction::join('products', 'transactions.product_id', '=', 'products.id')
            ->select(
                'products.category',
                DB::raw('SUM(transactions.total_price) as total_sales'),
                DB::raw('COUNT(transactions.id) as transaction_count')
            )
            ->whereNotNull('products.category')
            ->groupBy('products.category')
            ->orderBy('total_sales', 'desc')
            ->get();

        // --- Grafik Mingguan ---
        $weeklySales = Transaction::select(
            DB::raw('WEEK(created_at) as week'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(total_price) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->groupBy('year', 'week')
        ->orderBy('year', 'desc')
        ->orderBy('week', 'desc')
        ->take(8)
        ->get();

        $weeklyLabels = $weeklySales->map(function($week) {
            return 'Week ' . $week->week . ' (' . $week->year . ')';
        });

        // MENGIRIM DATA KE VIEW
        // compact(): membuat array dari variabel-variabel
        // sama dengan ['totalSales' => $totalSales, 'totalTransactions' => $totalTransactions, ...]
        return view('admin.dashboard', compact(
            'totalSales', 'totalTransactions', 'totalUsers', 'totalProducts',
            'monthlySales', 'monthlyLabels', 'recentTransactions', 'topProducts',
            'marketSales', 'marketLabels', 'purchasePatterns', 'salesByCategory',
            'weeklySales', 'weeklyLabels'
        ));
    }

    // =================================================================
    // 2. USER MANAGEMENT
    // CARA PAKAI: Method ini dipanggil ketika admin membuka halaman users
    // ROUTE: Route::get('/users', [AdminController::class, 'users'])
    // =================================================================

    // READ: Menampilkan daftar user
    public function users()
    {
        // withTrashed(): tampilkan semua user termasuk yang sudah di-soft delete
        // paginate(20): bagi data menjadi halaman (20 data per halaman)
        $users = User::withTrashed()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // CREATE: Menampilkan form tambah user
    public function createUser()
    {
        // View form create ada di resources/views/admin/users/create.blade.php
        return view('admin.users.create');
    }

    // STORE: Menyimpan data user baru
    public function storeUser(Request $request)
    {
        // VALIDASI INPUT:
        // 'required' = wajib diisi
        // 'unique:users' = email tidak boleh sama dengan yang sudah ada di tabel users
        // 'confirmed' = password harus ada konfirmasi (password_confirmation field)
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user'
        ]);

        // Enkripsi password sebelum disimpan
        $data['password'] = bcrypt($data['password']);

        // INSERT ke database
        User::create($data);

        // Redirect ke halaman users dengan flash message success
        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    // EDIT: Menampilkan form edit user
    public function editUser(User $user)
    {
        // ROUTE MODEL BINDING: Laravel otomatis mencari user berdasarkan ID di URL
        // Contoh URL: /users/1/edit → User::find(1)
        return view('admin.users.edit', compact('user'));
    }

    // UPDATE: Memperbarui data user
    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            // Email unik, kecuali untuk user dengan ID ini
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user'
        ]);

        // Cek jika password diisi, update password
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // UPDATE database
        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui');
    }

    // UPDATE ROLE: Fitur cepat ganti role tanpa masuk form edit
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,user']);
        $user->update(['role' => $request->role]);
        return redirect()->back()->with('success', 'Role user berhasil diupdate');
    }

    // SOFT DELETE: Menghapus sementara (deleted_at diisi timestamp)
    public function destroyUser(User $user)
    {
        // Cegah admin menghapus akun sendiri
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete(); // Soft delete

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }

    // RESTORE: Mengembalikan user yang di-soft delete
    public function restoreUser($id)
    {
        // Cari user termasuk yang sudah dihapus
        $user = User::withTrashed()->findOrFail($id);
        $user->restore(); // Set deleted_at menjadi NULL

        return redirect()->route('admin.users')->with('success', 'User berhasil dikembalikan');
    }

    // FORCE DELETE: Hapus permanen dari database
    public function forceDeleteUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus permanen akun sendiri');
        }

        $user->forceDelete(); // Hapus permanen

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus permanen');
    }

    // =================================================================
    // 3. PRODUCT MANAGEMENT
    // CARA PAKAI: Route::get('/products', [AdminController::class, 'products'])
    // =================================================================

    public function products()
    {
        // Tampilkan produk dengan info user pembuatnya
        $products = Product::withTrashed()->with('user')->paginate(20);
        return view('admin.products', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048' // Format gambar, max 2MB
        ]);

        // Upload gambar ke storage
        if ($request->hasFile('image')) {
            // Simpan di storage/app/public/products
            // Contoh: products/abc123.jpg
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroyProduct(Product $product)
    {
        // Cek apakah produk sudah punya transaksi
        if ($product->transactions()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus produk yang sudah memiliki transaksi');
        }

        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    public function restoreProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dikembalikan');
    }

    public function forceDeleteProduct($id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        if ($product->transactions()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus permanen produk yang sudah memiliki transaksi');
        }

        $product->forceDelete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus permanen');
    }

    // =================================================================
    // 4. TRANSAKSI & EXPORT
    // CARA PAKAI: Route::get('/transactions', [AdminController::class, 'transactions'])
    // =================================================================

    public function transactions()
    {
        // Tampilkan transaksi dengan relasi user dan product
        $transactions = Transaction::withTrashed()->with(['user', 'product'])->paginate(20);
        return view('admin.transactions', compact('transactions'));
    }

    public function restoreTransaction($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->restore();

        return redirect()->route('admin.transactions')->with('success', 'Transaction berhasil dikembalikan');
    }

    public function forceDeleteTransaction($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->forceDelete();

        return redirect()->route('admin.transactions')->with('success', 'Transaction berhasil dihapus permanen');
    }

    public function exportSales()
    {
        // Export data ke Excel menggunakan class SalesExport
        // Nama file: laporan_penjualan_2024-12-25_14-30-45.xlsx
        return Excel::download(new SalesExport, 'laporan_penjualan_' . date('Y-m-d_H-i-s') . '.xlsx');
    }
}