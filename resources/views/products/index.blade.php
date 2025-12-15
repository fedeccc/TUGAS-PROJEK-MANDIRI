@extends('layouts.app')

@section('title', 'Products - DataTables')

@section('content')
<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">
        <h2>Products</h2>

        <a href="{{ route('products.create') }}" class="btn btn-warning">Tambah Produk</a>
    </div>

    <table id="products-table" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Created</th>
                <th>Deleted</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>

</div>

@push('scripts')
<script>
$(function() {

    var table = $('#products-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('products.data') }}",
            data: function(d) {
                d._token = '{{ csrf_token() }}';
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'brand', name: 'brand' },
            { data: 'category', name: 'category' },
            { data: 'price', name: 'price' },
            { data: 'stock', name: 'stock' },
            { data: 'created_at', name: 'created_at' },
            { data: 'deleted_at', name: 'deleted_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // Always reload table on page load to ensure fresh data
    table.ajax.reload(null, false);

});
</script>
@endpush

@endsection
