 @extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Edit Item Keranjang</h4>
    <a href="{{ route('carts.index') }}" class="btn btn-secondary">Kembali ke Keranjang</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Item</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('carts.update', $cart->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_id" class="form-label fw-bold">Produk</label>
                            <select name="product_id" id="product_id" class="form-select" required>
                                <option value="">Pilih Produk</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ $cart->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label fw-bold">Jumlah</label>
                            <input type="number" name="quantity" id="quantity" class="form-control"
                                   value="{{ $cart->quantity }}" min="1" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Harga Satuan</label>
                                <p class="form-control-plaintext" id="unit-price">
                                    Rp {{ number_format($cart->product->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Total Harga</label>
                                <p class="form-control-plaintext fw-bold text-success" id="total-price">
                                    Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('carts.show', $cart->id) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Preview Produk</h5>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/'.$cart->product->image) }}" class="img-fluid rounded mb-3" alt="{{ $cart->product->name }}" style="max-height: 200px;">
                <h6>{{ $cart->product->name }}</h6>
                <p class="text-muted small">{{ Str::limit($cart->product->description, 100) }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Tambahan</h5>
            </div>
            <div class="card-body">
                <p><strong>Ditambahkan:</strong><br>{{ $cart->created_at->format('d M Y, H:i') }}</p>
                <p><strong>Terakhir Update:</strong><br>{{ $cart->updated_at->format('d M Y, H:i') }}</p>
                <p><strong>Status:</strong><br><span class="badge bg-success">Aktif</span></p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Update price when product changes
    $('#product_id').change(function() {
        const productId = $(this).val();
        if (productId) {
            // You would need to fetch product data via AJAX or have it preloaded
            // For now, we'll keep the current product price
        }
    });

    // Update total when quantity changes
    $('#quantity').change(function() {
        const quantity = parseInt($(this).val()) || 0;
        const unitPrice = {{ $cart->product->price }};
        const total = quantity * unitPrice;

        $('#total-price').text('Rp ' + total.toLocaleString('id-ID'));
    });

    // Initial calculation
    $('#quantity').trigger('change');
});
</script>
@endsection
