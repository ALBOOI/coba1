@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success text-center mb-4">
            {{ session('success') }}
        </div>
    @endif
<!-- Hero Section -->
    <div class="hero-section" style="background-image: url('{{ asset('wallpaper.webp') }}'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; color: white;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">Easy Shopping & Fashion Here</h1>
                    <p class="lead">Temukan koleksi baju terbaru dengan harga terjangkau dan kualitas premium.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Lihat Produk</a>
                </div>
            </div>
        </div>
    </div>

<!-- Produk dengan jarak dari hero section -->
<div class="container mt-5">
    <h2 class="mb-4">Daftar Produk</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('kemeja.jpg') }}" class="card-img-top" alt="Baju Pria">
                <div class="card-body">
                    <h5 class="card-title">Kemeja Casual Pria</h5>
                    <p class="card-text">Rp 150.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="1">
                        <input type="hidden" name="product_name" value="Kemeja Casual Pria">
                        <input type="hidden" name="product_price" value="150000">
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control mb-2" style="width: 80px;">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('jersey.jpg') }}" class="card-img-top" alt="Jersey">
                <div class="card-body">
                    <h5 class="card-title">Jersey</h5>
                    <p class="card-text">Rp 250.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="2">
                        <input type="hidden" name="product_name" value="Jersey">
                        <input type="hidden" name="product_price" value="250000">
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control mb-2" style="width: 80px;">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('baju kaos.jpg') }}" class="card-img-top" alt="Baju Kaos Pria">
                <div class="card-body">
                    <h5 class="card-title">Baju Kaos Pria</h5>
                    <p class="card-text">Rp 200.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="3">
                        <input type="hidden" name="product_name" value="Baju Kaos Pria">
                        <input type="hidden" name="product_price" value="200000">
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control mb-2" style="width: 80px;">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection