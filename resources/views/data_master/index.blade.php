@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Data Master
                        <a href="{{ route('data-master.create') }}" class="btn btn-primary">➕ Tambah Data</a>
                        @if(request('trashed'))
                            <a href="{{ route('data-master.index') }}" class="btn btn-secondary ms-2">🔄 Show Active</a>
                        @else
                            <a href="{{ route('data-master.index', ['trashed' => 1]) }}" class="btn btn-warning ms-2">🗑️ Soft Deletes</a>
                        @endif
                        <a href="{{ route('data-master.export') }}" class="btn btn-success float-end">📊 Export to Excel</a>
                        <button type="button" class="btn btn-info float-end me-2" data-bs-toggle="modal" data-bs-target="#importModal">📤 Import Excel</button>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Inline Create Form -->
                    <div class="mb-4">
                        <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#createForm" aria-expanded="false" aria-controls="createForm">
                            ➕ Buat Data Baru (Muncul di Bawah)
                        </button>
                        <div class="collapse" id="createForm">
                            <div class="card card-body">
                                <form action="{{ route('data-master.store') }}" method="POST" id="createDataForm">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="category" class="form-label">Category</label>
                                            <input type="text" class="form-control" id="category" name="category">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-3">Simpan & Munculkan di Bawah</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered" id="data-master-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Created At</th>
                                <th>Deleted At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data Master from Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('data-master.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Select Excel File</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Supported formats: .xlsx, .xls, .csv</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>

<script>
$(document).ready(function() {
    var table = $('#data-master-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('data-master.index', request()->query()) }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description' },
            { data: 'category', name: 'category' },
            { data: 'created_at', name: 'created_at' },
            { data: 'deleted_at', name: 'deleted_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // Handle form submission via AJAX to refresh table without page reload
    $('#createDataForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Refresh the DataTable
                table.ajax.reload();
                // Collapse the form
                $('#createForm').collapse('hide');
                // Reset the form
                $('#createDataForm')[0].reset();
                // Show success message
                alert('Data berhasil dibuat dan muncul di bawah!');
            },
            error: function(xhr) {
                alert('Error: ' + xhr.responseJSON.message);
            }
        });
    });
});
</script>
@endsection
