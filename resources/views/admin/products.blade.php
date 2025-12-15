@extends('layouts.app')

@section('title', 'Kelola Produk - TokoLaptop')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">📦 Kelola Produk</h1>
            <div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary me-2">
                    ➕ Tambah Produk
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="productsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Penjual</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    @if($product->description)
                                    <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $product->category ?? 'Tidak ada kategori' }}</span>
                                </td>
                                <td><strong class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge
                                        @if($product->stock > 10) bg-success
                                        @elseif($product->stock > 0) bg-warning
                                        @else bg-danger
                                        @endif">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>{{ $product->user ? $product->user->name : 'User tidak ditemukan' }}</td>
                                <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">
                                             Edit
                                        </a>
                                        @if($product->trashed())
                                        <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">
                                                 Restore
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.products.force-delete', $product->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Force Delete
                                            </button>
                                        </form>
                                        @else
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                 Hapus
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i>Belum ada produk</i>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
