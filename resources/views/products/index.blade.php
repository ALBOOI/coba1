@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Daftar Produk</h2>
    <div class="row">
        <!-- Produk 1 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="kemeja.jpg" class="card-img-top" alt="Kemeja Casual Pria">
                <div class="card-body">
                    <h5 class="card-title">Kemeja Casual Pria</h5>
                    <p class="card-text">Rp 150.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="1">
                        <input type="hidden" name="product_name" value="Kemeja Casual Pria">
                        <input type="hidden" name="product_price" value="150000">
                        <div class="d-flex align-items-center">
                            <label for="quantity1" class="me-2">Jumlah:</label>
                            <input type="number" name="quantity" id="quantity1" value="1" min="1" max="10" class="form-control" style="width: 80px;">
                        </div>
                        <button type="submit" class="btn btn-primary mt-2">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Produk 2 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="jersey.jpg" class="card-img-top" alt="Dress Elegan Wanita">
                <div class="card-body">
                    <h5 class="card-title">Jersey</h5>
                    <p class="card-text">Rp 250.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="2">
                        <input type="hidden" name="product_name" value="Dress Elegan Wanita">
                        <input type="hidden" name="product_price" value="250000">
                        <div class="d-flex align-items-center">
                            <label for="quantity2" class="me-2">Jumlah:</label>
                            <input type="number" name="quantity" id="quantity2" value="1" min="1" max="10" class="form-control" style="width: 80px;">
                        </div>
                        <button type="submit" class="btn btn-primary mt-2">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Produk 3 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="baju kaos.jpg" class="card-img-top" alt="Jaket Hoodie Unisex">
                <div class="card-body">
                    <h5 class="card-title">Baju Kaos Pria</h5>
                    <p class="card-text">Rp 200.000</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="3">
                        <input type="hidden" name="product_name" value="Jaket Hoodie Unisex">
                        <input type="hidden" name="product_price" value="200000">
                        <div class="d-flex align-items-center">
                            <label for="quantity3" class="me-2">Jumlah:</label>
                            <input type="number" name="quantity" id="quantity3" value="1" min="1" max="10" class="form-control" style="width: 80px;">
                        </div>
                        <button type="submit" class="btn btn-primary mt-2">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection