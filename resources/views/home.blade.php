 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoLaptop - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #1a1a1a;
            font-family: 'Inter', sans-serif;
        }
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0;
        }
        .navbar-brand {
            font-weight: 600;
            color: #2563eb !imlllllportant;
            font-size: 1.5rem;
        }
        .nav-link {
            color: #6b7280 !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #2563eb !important;
        }
        .search-bar input {
            border-radius: 8px;
            width: 300px;
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            color: #1a1a1a;
            padding: 0.5rem 1rem;
        }
        .search-bar input::placeholder {
            color: #9ca3af;
        }
        .search-bar input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .hero-section {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 4rem 0;
            text-align: center;
        }
        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }
        .hero-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }
        .btn-primary-custom {
            background: #746d6d;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-primary-custom:hover {
            background: #827d7d;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            color: white;
            text-decoration: none;
        }
        .btn-outline-custom {
            border: 2px solid #d1d5db;
            color: #6b7280;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-outline-custom:hover {
            border-color: #2563eb;
            color: #2563eb;
            text-decoration: none;
        }
        .product-card {
            background: #484444;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);   
        }
        .product-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }
        .product-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a1a;
        }
        .price {
            color: #2563eb;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .btn-cart {
            background: #10b981;
            border: none;
            color: white;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-cart:hover {
            background: #059669;
            transform: scale(1.02);
        }
        .btn-buy {
            background: #2563eb;
            border: none;
            color: white;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-buy:hover {
            background: #1d4ed8;
            transform: scale(1.02);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: all 0.2s ease;
        }
        .card-img-top:hover {
            transform: scale(1.05);
        }
        .feature-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.2s ease;
            height: 100%;
        }
        .feature-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: #2563eb;
            font-size: 1.5rem;
        }
        .testimonial-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .newsletter-section {
            background: #2563eb;
            color: white;
            padding: 3rem 0;
            text-align: center;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2563eb;
        }
        .categories-section {
            background: #f8fafc;
            padding: 3rem 0;
        }
        .category-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.2s ease;
            height: 100%;
        }
        .category-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }
        .category-icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: #2563eb;
        }
        .category-link:hover .category-card {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">TokoLaptop</a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            @if($role === 'admin')
                <form class="d-flex ms-auto search-bar me-3" action="{{ route('admin.products') }}" method="GET">
                    <input class="form-control me-2" type="text" name="search" placeholder="Cari laptop..." aria-label="Search">
                    <button class="btn btn-light" type="submit">Cari</button>
                </form>

                <ul class="navbar-nav"> 
            @else
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('carts.index') }}"> Keranjang</a>
                    </li>
            @endif

                @auth
                    <li class="nav-item">
                        <span class="navbar-text me-3 text-dark">Halo, {{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm fw-bold"> Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-light me-2">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-outline-light">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Spacing agar tidak ketutup navbar -->
<div style="margin-top: 90px;"></div>

<!-- 🧡 HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">{{ $welcomeMessage }}</h1>
                <p class="hero-subtitle">
                    @if($role === 'admin')
                        Akses semua fitur manajemen sistem dari dashboard Anda.
                    @elseif($role === 'petugas')
                        Kelola pesanan, stok, dan layani pelanggan dengan efisien.
                    @else
                        Koleksi lengkap laptop berkualitas dengan harga terbaik. Dari gaming hingga bisnis, kami siap memenuhi kebutuhan Anda.
                    @endif
                </p>
                <div class="d-flex gap-3">
                    @if($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary-custom">Dashboard Admin</a>
                        <a href="{{ route('admin.users') }}" class="btn-outline-custom">Kelola User</a>
                    @elseif($role === 'petugas')
                        <a href="{{ route('petugas.dashboard') }}" class="btn-primary-custom">Dashboard Petugas</a>
                        <a href="{{ route('petugas.orders') }}" class="btn-outline-custom">Kelola Pesanan</a>
                    @else
                        <a href="#products" class="btn-primary-custom">Belanja Sekarang</a>
                        <a href="#features" class="btn-outline-custom">Fitur Unggulan</a>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-4">
                        <div class="stats-number">1000+</div>
                        <p class="text-muted">Produk Tersedia</p>
                    </div>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="stats-number">50+</div>
                        <p class="text-muted">Merek Terpercaya</p>
                    </div>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="stats-number">24/7</div>
                        <p class="text-muted">Dukungan</p>
                    </div>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="stats-number">99%</div>
                        <p class="text-muted">Kepuasan Pelanggan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-4 bg-light">
    <div class="container">
        <h3 class="mb-4 fw-bold">Kategori Populer</h3>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="{{ route('home', ['category' => 'Gaming']) }}" class="category-link text-decoration-none">
                    <div class="category-card text-center p-3">
                        <div class="category-icon mb-2">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h6 class="mb-0">Laptop Gaming</h6>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('home', ['category' => 'Bisnis']) }}" class="category-link text-decoration-none">
                    <div class="category-card text-center p-3">
                        <div class="category-icon mb-2">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h6 class="mb-0">Laptop Bisnis</h6>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('home', ['category' => 'Ultrabook']) }}" class="category-link text-decoration-none">
                    <div class="category-card text-center p-3">
                        <div class="category-icon mb-2">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h6 class="mb-0">Ultrabook</h6>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('home', ['category' => '2-in-1']) }}" class="category-link text-decoration-none">
                    <div class="category-card text-center p-3">
                        <div class="category-icon mb-2">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h6 class="mb-0">Laptop 2-in-1</h6>
                    </div>
                </a>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-outline-primary">Tampilkan Semua Produk</a>
        </div>
    </div>
</section>

<!-- ✨ FEATURES SECTION -->
<section id="features" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" style="font-weight: 700; color: #1a1a1a;">
            @if($role === 'admin')
                Fitur Admin Noctura Technology
            @else
                Mengapa Memilih TokoLaptop?
            @endif
        </h2>
        <div class="row g-4">
            @foreach($features as $feature)
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        {{ $feature['icon'] }}
                    </div>
                    <h5 style="font-weight: 600; color: #1a1a1a;">{{ $feature['title'] }}</h5>
                    <p style="color: #6b7280;">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 💻 PRODUK SECTION -->
<div class="container" id="products">
    <h3 class="text-center mb-4 fw-bold"> Kategori Laptop Terbaru</h3>

    @if($role === 'admin')
        <div class="d-flex justify-content-center mb-4">
            @if($showTrashed)
                <a href="{{ route('home') }}" class="btn btn-secondary me-2"> Show Active Products</a>
            @else
                <a href="{{ route('home', ['trashed' => 1]) }}" class="btn btn-warning me-2"> Show Trashed Products</a>
            @endif
            <a href="{{ route('products.create') }}" class="btn btn-primary"> Tambah Produk</a>
        </div>
    @endif

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 border-0 shadow-sm text-center {{ $product->trashed() ? 'opacity-50' : '' }}">
                    <div class="position-relative">
                        @if($product->trashed())
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-danger">Deleted</span>
                            </div>
                        @else
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-danger">Hot</span>
                            </div>
                        @endif
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=400&q=80' }}" class="card-img-top" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/400x200/2d2d2d/ffffff?text={{ urlencode($product->name) }}'">
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">{{ $product->name }}</h5>
                        <p class="text-muted small">{{ $product->brand }}</p>
                        <p class="price mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="text-muted small">Stock: {{ $product->stock }}</p>
                        <div class="rating mb-3">
                            ⭐⭐⭐⭐⭐ <small class="text-muted">(4.8)</small>
                        </div>

                        @if($role === 'admin' || ($role === 'user' && auth()->id() === $product->user_id))
                            <div class="d-flex gap-1 mb-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning flex-fill"> Edit</a>
                                @if($product->trashed())
                                    <form action="{{ route('products.restore', $product->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success w-100"> Restore</button>
                                    </form>
                                    <form action="{{ route('products.force-delete', $product->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Are you sure you want to permanently delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100"> Force Delete</button>
                                    </form>
                                @else
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100">Delete</button>
                                    </form>
                                @endif
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            @auth
                                <form action="{{ route('carts.store') }}" method="POST" class="flex-fill">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-cart w-100" {{ $product->trashed() ? 'disabled' : '' }}> + Keranjang</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-cart w-100" {{ $product->trashed() ? 'style="pointer-events: none; opacity: 0.5;"' : '' }}> Login untuk + Keranjang</a>
                            @endauth
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-buy flex-fill" {{ $product->trashed() ? 'style="pointer-events: none; opacity: 0.5;"' : '' }}> Beli</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">Tidak ada produk {{ $showTrashed ? 'yang dihapus' : '' }}</h4>
            @if($role === 'admin' && !$showTrashed)
                <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">➕ Tambah Produk Pertama</a>
            @endif
        </div>
    @endif
</div>

<!-- 🏆 TESTIMONIALS SECTION -->
< class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold"> Apa Kata Pelanggan Kami?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <div class="mb-3">
                        <img src="https://cdn.discordapp.com/attachments/1421430067061325976/1445983356557721794/happis.jpg?ex=69325471&is=693102f1&hm=2070ef5edd4c22100a8e686a9b48d82b34bc118a185f851395cc3f691ad3967e&" class="rounded-circle" alt="Customer" style="width: 60px; height: 60px;">
                    </div>
                    <p>"Pelayanan sangat memuaskan! Laptop yang saya beli berkualitas tinggi dan pengirimannya cepat."</p>
                    <h6 class="text-warning">⭐⭐⭐⭐⭐</h6>
                    <small class="text-muted">-Hafizh Si Petualang</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <div class="mb-3">
                        <img src="https://cdn.discordapp.com/attachments/1421430067061325976/1445983131621523541/WhatsApp_Image_2025-11-26_at_20.03.30_c1edd86d.jpg?ex=6932543b&is=693102bb&hm=96b2602a62b473bb1420c71970d4a7c6d02c3980bb1e61970089dd5100dbd37a&" class="rounded-circle" alt="Customer" style="width: 60px; height: 60px;">
                    </div>
                    <p>"Harga kompetitif dan ada garansi resmi. Sudah 3 kali belanja di sini dan selalu puas!"</p>
                    <h6 class="text-warning">⭐⭐⭐⭐⭐</h6>
                    <small class="text-muted">-Ahtar SiManungkik</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card text-center">
                    <div class="mb-3">
                        <img src="https://cdn.discordapp.com/attachments/1421430067061325976/1445982438361661593/jovan.jpg?ex=69325396&is=69310216&hm=636ec17a9da84bb35be18b3c58660a757b2909dec8f7caefc511be9e1267d0e2&" class="rounded-circle" alt="Customer" style="width: 60px; height: 60px;">
                    </div>
                    <p>"Website mudah digunakan dan customer service responsif. Recommended banget!"</p>
                    <h6 class="text-warning">⭐⭐⭐⭐</h6>
                    <small class="text-muted">-Joban Sihombink</small>
                </div>
            </div>
        </div>
    </div>


<!-- 🧾 FOOTER -->
<footer class="mt-5" style="background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%); color: #ffffff; border-top: 2px solid #ff6600;">
    <div class="container py-5">
        <div class="row g-4">
            < class="col-md-4">
                <h5 class="mb-3" style="color: #ff6600;"> TokoLaptop</h5>
                <p>Temukan berbagai merek laptop terbaik dengan harga terjangkau dan garansi resmi. Kami menyediakan produk berkualitas dengan pelayanan prima.</p>

            </div>
            <div class="col-md-4">
                <h5 class="mb-3" style="color: #ff6600;"> Link Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('admin.products') }}" class="text-white text-decoration-none"> Produk</a></li>
                    <li class="mb-2"><a href="{{ route('data-master.index') }}" class="text-white text-decoration-none"> Data Master</a></li>
                    <li class="mb-2"><a href="{{ route('transactions.index') }}" class="text-white text-decoration-none"> Transaksi</a></li>
                    <li class="mb-2"><a href="{{ route('landing') }}" class="text-white text-decoration-none"> Beranda</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3" style="color: #ff6600;"> Kontak Kami</h5>
                <p class="mb-2"><strong>Email:</strong>feliusdevinchandra@smkwikrama.sch.id</p>
                <p class="mb-2"><strong>Telepon:</strong>08-878-3116-6585</p>
                <p class="mb-2"><strong>Alamat:</strong> Bogor, Indonesia</p>
                <p class="mb-2"><strong>Jam Operasional:</strong> 24/7 Online</p>
            </div>
        </div>
        <hr class="my-4" style="border-color: #444;">
        <div class="text-center">
            <p class="mb-0">© 2025 <strong style="color: #ff6600;">Noctura Tech </strong> —  | <a href="#" class="text-white text-decoration-none">Kebijakan Privasi</a> | <a href="#" class="text-white text-decoration-none">Syarat & Ketentuan</a></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
