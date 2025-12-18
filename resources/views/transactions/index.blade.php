@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Transaksi Saya</h2>

    @forelse($transactions as $dateHour => $group)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Waktu Checkout: {{ \Carbon\Carbon::createFromFormat('Y-m-d H', $dateHour)->format('d M Y H:i') }}</strong>
            </div>
            <div class="card-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Barang</th>
                            <th>Quantity</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1 @endphp
                        @foreach($group as $trx)
                        <tr>
                            <td>{{ $no++ }}</td>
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
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin membatalkan pembelian produk ini?')">
                                            Pembatalan Pembelian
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
        <p class="text-muted">Tidak ada transaksi.</p>
    @endforelse
</div>
@endsection