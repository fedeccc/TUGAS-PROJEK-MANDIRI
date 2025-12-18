@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Keranjang Belanja</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($carts as $cart)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $cart->product->name ?? 'Produk tidak ditemukan' }}</td>
                    <td>{{ $cart->quantity }}</td>
                    <td>Rp {{ number_format($cart->quantity * ($cart->product->price ?? 0), 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('carts.destroy', $cart->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus dari keranjang?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Keranjang kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('home') }}" class="btn btn-secondary">Lanjut Belanja</a>
        @if(count($carts) > 0)  
            <form action="{{ route('carts.checkout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success">Checkout</button>
            </form>
        @else
            <button class="btn btn-success" disabled>Checkout</button>
        @endif
    </div>
</div>
@endsection