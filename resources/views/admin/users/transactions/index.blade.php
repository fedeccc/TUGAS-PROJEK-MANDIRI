@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Transaksi Saya</h2>

    @forelse($transactions as $dateHour => $group)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Waktu Checkout: {{ \Carbon\Carbon::parse($dateHour . ':00:00')->format('d M Y H:i') }}</strong>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($group as $trx)
                        <tr>
                            <td>{{ $trx->product->name ?? 'Produk tidak ditemukan' }}</td>
                            <td>{{ $trx->quantity }}</td>
                            <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $trx->status === 'pending' ? 'warning' : ($trx->status === 'cancelled' ? 'danger' : 'success') }}">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td>
                                @if($trx->status === 'pending')
                                    <form method="POST" action="{{ route('users.transactions.cancel', $trx->id) }}" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin batalkan pesanan ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p>Tidak ada transaksi.</p>
    @endforelse
</div>
@endsection