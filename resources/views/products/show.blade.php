@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-5">
        <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid">
    </div>
    <div class="col-md-7">
        <h3>{{ $product->name }}</h3>
        <p>{{ $product->description }}</p>
        <h4>Rp {{ number_format($product->price) }}</h4>
        @auth
            <form action="{{ route('carts.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="btn btn-success">Tambah ke Keranjang</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-success">Login untuk Menambah ke Keranjang</a>
        @endauth
    </div>
</div>
@endsection
    