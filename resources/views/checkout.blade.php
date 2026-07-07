@extends('template.layouts')

{{-- Judul halaman --}}
@section('title', 'Checkout Page')

{{-- Isi halaman checkout --}}
@section('content')

<div class="container">
    <div class="row">

        {{-- Heading halaman --}}
        <div class="col-12 pt-2">
            <h1>Checkout Page</h1>
            <p>Ini adalah halaman checkout</p>
        </div>

        <div class="col-12">

            {{-- Menampilkan pesan sukses --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Menampilkan pesan error --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Mengecek apakah keranjang memiliki produk --}}
            @if(isset($cartItems) && $cartItems->count() > 0)

                {{-- Tabel ringkasan produk yang akan dibeli --}}
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Menampilkan seluruh item yang ada di keranjang --}}
                        @foreach($cartItems as $item)
                            <tr>

                                {{-- Nama produk --}}
                                <td>{{ $item->product->name }}</td>

                                {{-- Harga satuan produk --}}
                                <td>
                                    Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                </td>

                                {{-- Jumlah produk yang dibeli --}}
                                <td>{{ $item->quantity }}</td>

                                {{-- Total harga per produk --}}
                                <td>
                                    Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>

                {{-- Form checkout untuk membuat pesanan --}}
                <form method="POST" action="{{ route('make.order') }}">

                    {{-- Token keamanan Laravel --}}
                    @csrf

                    {{-- Input alamat pengiriman --}}
                    <div class="mb-3">
                        <label for="address" class="form-label">
                            Shipping Address
                        </label>

                        <textarea
                            class="form-control"
                            id="address"
                            name="address"
                            rows="3"
                            required></textarea>
                    </div>

                    {{-- Tombol untuk menyelesaikan pesanan --}}
                    <button type="submit" class="btn btn-primary">
                        Place Order
                    </button>

                </form>

            @else

                {{-- Pesan jika keranjang masih kosong --}}
                <p>
                    Your cart is empty. Please add some products to proceed to checkout.
                </p>

            @endif

        </div>
    </div>
</div>

@endsection