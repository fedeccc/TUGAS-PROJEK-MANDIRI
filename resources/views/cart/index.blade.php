    @extends('layouts.app')

    @section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Keranjang Belanja</h4>
            <a href="{{ route('home') }}" class="btn btn-primary">Lanjut Belanja</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table id="cart-table" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>User</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-end">
            <form action="{{ route('carts.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-lg">
                    Checkout
                </button>
            </form>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
    $(function () {
        $('#cart-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('carts.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'product_name', name: 'product.name' },
                { data: 'user_name', name: 'user.name' },
                { data: 'quantity', name: 'quantity' },
                { data: 'total_price', name: 'total_price' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
            }
        });
    });
    </script>
    @endsection
