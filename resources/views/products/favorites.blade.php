    @extends('layouts.app')

    @section('title', 'Produk Favorit - TokoLaptop')

    @section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">❤️ Produk Favorit</h1>
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    ← Kembali ke Beranda
                </a>
            </div>

            @if($favorites->count() > 0)
                <div class="row">
                    @foreach($favorites as $favorite)
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100">
                                @if($favorite->product->image)
                                    <img src="{{ asset('storage/' . $favorite->product->image) }}"
                                        class="card-img-top" alt="{{ $favorite->product->name }}"
                                        style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                        style="height: 200px;">
                                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $favorite->product->name }}</h5>
                                    <p class="card-text text-muted">{{ $favorite->product->brand }}</p>
                                    <p class="card-text fw-bold text-success">
                                        Rp {{ number_format($favorite->product->price, 0, ',', '.') }}
                                    </p>

                                    <div class="mt-auto">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('products.show', $favorite->product) }}"
                                            class="btn btn-primary flex-fill">
                                                👁️ Lihat Detail
                                            </a>
                                            <form action="{{ route('products.like', $favorite->product) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    ❤️
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $favorites->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-heart-broken text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted">Belum ada produk favorit</h4>
                    <p class="text-muted">Jelajahi produk dan tambahkan ke favorit Anda!</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        🛍️ Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endsection
