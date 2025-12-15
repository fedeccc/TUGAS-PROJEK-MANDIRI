@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Detail Item Keranjang</h4>
    <a href="{{ route('carts.index') }}" class="btn btn-secondary">Kembali ke Keranjang</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Item</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img src="{{ asset('storage/'.$cart->product->image) }}" class="img-fluid rounded" alt="{{ $cart->product->name }}">
                    </div>
                    <div class="col-md-8">
                        <h4>{{ $cart->product->name }}</h4>
                        <p class="text-muted">{{ $cart->product->description }}</p>

                        <div class="row mt-3">
                            <div class="col-sm-6">
                                <strong>Harga Satuan:</strong><br>
                                <span class="h5 text-primary">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="col-sm-6">
                                <strong>Jumlah:</strong><br>
                                <span class="h5">{{ $cart->quantity }}</span>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Total Harga:</strong><br>
                                <span class="h4 text-success">Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="col-sm-6">
                                <strong>Status:</strong><br>
                                <span class="badge bg-success">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('carts.edit', $cart->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Item
                    </a>

                    <form action="{{ route('carts.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Hapus dari Keranjang
                        </button>
                    </form>

                    <hr>

                    <a href="{{ route('carts.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i> Lihat Semua Item
                    </a>

                    <a href="{{ route('home') }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i> Tambah Item Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
