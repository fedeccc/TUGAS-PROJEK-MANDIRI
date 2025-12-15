@extends('layouts.app')

@section('title', 'Laporan Penjualan - TokoLaptop')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0"> Laporan Penjualan</h1>
            <div>
                <a href="{{ route('admin.export-sales') }}" class="btn btn-success me-2">
                    Export ke Excel
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="transactionsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Pembeli</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr>
                                <td><code>#{{ $transaction->id }}</code></td>
                                <td>{{ $transaction->user?->name ?? 'User tidak ditemukan' }}</td>
                                <td>
                                    <strong>{{ $transaction->product?->name ?? 'Produk tidak ditemukan' }}</strong>
                                    @if($transaction->product?->category)
                                        <br><small class="text-muted">{{ $transaction->product->category }}</small>
                                    @endif
                                </td>
                                <td><span class="badge bg-secondary">{{ $transaction->quantity }}</span></td>
                                <td>Rp {{ number_format($transaction->product?->price ?? 0, 0, ',', '.') }}</td>
                                <td><strong class="text-success">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
                                <td>{{ $transaction->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    @if($transaction->deleted_at)
                                        <a href="{{ route('admin.transactions.restore', $transaction->id) }}" class="btn btn-sm btn-warning">Restore</a>
                                        <form action="{{ route('admin.transactions.force-delete', $transaction->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to permanently delete this transaction?')">Force Delete</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i>Belum ada transaksi</i>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#transactionsTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        },
        "pageLength": 20,
        "order": [[ 0, "desc" ]],
        "columnDefs": [
            { "orderable": false, "targetas": [1, 2, 7] } // non-sortable: Pembeli, Produk, Aksi
        ]
    });
});
</script>
@endsection
