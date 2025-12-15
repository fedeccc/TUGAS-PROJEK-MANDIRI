@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Data Master Details</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Name:</strong> {{ $dataMaster->name }}
                    </div>
                    <div class="mb-3">
                        <strong>Description:</strong> {{ $dataMaster->description }}
                    </div>
                    <div class="mb-3">
                        <strong>Category:</strong> {{ $dataMaster->category }}
                    </div>
                    <div class="mb-3">
                        <strong>Created At:</strong> {{ $dataMaster->created_at }}
                    </div>
                    <div class="mb-3">
                        <strong>Updated At:</strong> {{ $dataMaster->updated_at }}
                    </div>
                    <a href="{{ route('data-master.index') }}" class="btn btn-secondary">Back</a>
                    <a href="{{ route('data-master.edit', $dataMaster->id) }}" class="btn btn-primary">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
