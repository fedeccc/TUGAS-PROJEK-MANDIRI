    @extends('layouts.app')

    @section('title', 'Transactions - DataTables')

    @section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Transactions</h1>
            <div>
                </a>
                <a href="{{ route('transactions.export') }}" class="btn btn-success">
                     Export to Excel
                </a>
            </div>
        </div>
        <table id="transactions-table" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        $('#transactions-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("transactions.index") }}',
            columns: [
                { data: 'id', name: 'id' },
                { data: 'user_name', name: 'user_name' },
                { data: 'product_name', name: 'product_name' },
                { data: 'quantity', name: 'quantity' },
                { data: 'total_price', name: 'total_price' },
                { data: 'status', name: 'status' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
    </script>
    @endpush
    @endsection
