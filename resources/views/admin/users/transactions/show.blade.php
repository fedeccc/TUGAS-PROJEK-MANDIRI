@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Transaksi</h2>

    @if($transaction)
        <p><strong>Waktu Checkout:</strong> {{ $transaction->created_at->format('d M Y H:i') }}</p>
        <p><strong>Status:</strong> 
            <span class="badge bg-{{ $transaction->status === 'pending' ? 'warning' : ($transaction->status === 'cancelled' ? 'danger' : 'success') }}">
                {{ ucfirst($transaction->status) }}
            </span>
        </p>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $transaction->product->name ?? 'Produk tidak ditemukan' }}</td>
                    <td>Rp {{ number_format($transaction->product->price ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $transaction->quantity }}</td>
                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        @if($transaction->status === 'pending')
            <form action="{{ route('users.transactions.cancel', $transaction->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Batalkan pesanan ini?')">
                    Batalkan Pesanan
                </button>
            </form>
        @endif
    @else
        <div class="alert alert-danger">Transaksi tidak ditemukan.</div>
        <a href="{{ route('users.transactions.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    @endif
</div>
@endsection