@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Checkout</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($cart && count($cart) > 0)
    <div class="mb-4">
    <h5>Total Belanja: Rp {{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 0, ',', '.') }}</h5>
</div>
        <table class="table table-striped">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Aksi</th> <!-- Kolom baru -->
        </tr>
    </thead>
    <tbody>
        @foreach($cart as $item)
        <tr>
            <td>{{ $item['name'] }}</td>
            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
            <td>{{ $item['quantity'] }}</td>
            <td>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
            <td>
                <form action="{{ route('cart.remove', $item['id']) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

        <div class="d-flex gap-2 mt-3">
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali ke Produk</a>
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
    </form>
</div>
    @else
        <p>Keranjang Anda kosong.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Produk</a>
    @endif
</div>
@endsection