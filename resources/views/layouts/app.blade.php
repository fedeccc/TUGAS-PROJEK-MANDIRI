<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoLaptop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    @yield('styles')
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: #ff6600 !important;
        }
        .nav-link {
            color: #333 !important;
        }
        .nav-link:hover {
            color: #ff6600 !important;
        }
        .main-content {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            margin: 20px;
            padding: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            min-height: calc(100vh - 140px);
        }
        @auth
            @if(Auth::user()->role === 'admin')
                .main-content {
                    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
                    color: white;
                }
                .card {
                    background: rgba(255, 255, 255, 0.1);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    color: white;
                }
                .card-header {
                    background: rgba(255, 255, 255, 0.1);
                    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                    color: white;
                }
                .table {
                    color: white;
                }
                .table thead th {
                    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
                    color: #ff6600;
                }
                .table tbody td {
                    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                }
                .btn-primary {
                    background: linear-gradient(45deg, #ff6600, #ff8533);
                    border: none;
                }
                .btn-success {
                    background: linear-gradient(45deg, #28a745, #20c997);
                    border: none;
                }
                .btn-info {
                    background: linear-gradient(45deg, #17a2b8, #138496);
                    border: none;
                }
                .text-success {
                    color: #28a745 !important;
                }
                .text-primary {
                    color: #007bff !important;
                }
                .badge {
                    background: linear-gradient(45deg, #ff6600, #ff8533);
                }
                .alert-success {
                    background: rgba(40, 167, 69, 0.2);
                    border: 1px solid #28a745;
                    color: #28a745;
                }
            @endif
        @endauth
        .alert {
            border-radius: 10px;
            border: none;
        }
        @media (max-width: 768px) {
            .main-content {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('landing') }}">
            💻 TokoLaptop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                </li>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.users') }}">Kelola User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.products') }}">Kelola Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.transactions') }}">Laporan Penjualan</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Belanja</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('carts.index') }}">Keranjang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('transactions.index') }}">Transaksi</a>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <span class="navbar-text me-3">Halo, {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</div>

<!-- Footer -->
<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>💻 TokoLaptop</h5>
                <p>Aplikasi manajemen toko laptop dengan fitur lengkap untuk admin, petugas, dan pelanggan.</p>
            </div>
            <div class="col-md-4">
                <h5>Link Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('landing') }}" class="text-white">Beranda</a></li>
                    <li><a href="{{ route('admin.products') }}" class="text-white">Produk</a></li>
                    <li><a href="{{ route('transactions.index') }}" class="text-white">Transaksi</a></li>
                    <li><a href="{{ route('data-master.index') }}" class="text-white">Data Master</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Kontak</h5>
                <p>Email: info@tokolaptop.com</p>
                <p>Telepon: +62 123 456 789</p>
                <p>Alamat: Jakarta, Indonesia</p>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p>&copy; 2025 <b>TokoLaptop</b> — Dibuat dengan ❤️ menggunakan Laravel & Bootstrap.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
