@extends('template.layouts')

{{-- Judul halaman --}}
@section('title', 'Cart Page')

{{-- Isi halaman --}}
@section('content')

<div class="container">
    <div class="row">

        {{-- Heading halaman --}}
        <div class="col-12 pt-2">
            <h1>Cart Page</h1>
            <p>Ini adalah halaman cart</p>
        </div>

        <div class="col-12">

            {{-- Menampilkan pesan sukses setelah aksi berhasil --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Menampilkan pesan error jika terjadi kesalahan --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Mengecek apakah keranjang memiliki produk --}}
            @if(isset($cartItems) && $cartItems->count() > 0)

                {{-- Tabel daftar produk dalam keranjang --}}
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Melakukan perulangan setiap item di keranjang --}}
                        @foreach($cartItems as $item)
                            <tr>

                                {{-- Nama produk --}}
                                <td>{{ $item->product->name }}</td>

                                {{-- Harga satuan produk --}}
                                <td>
                                    Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                </td>

                                {{-- Form untuk mengubah jumlah produk --}}
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                        @csrf
                                        @method('PUT')

                                        {{-- Input jumlah produk --}}
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            class="form-control d-inline-block w-auto">

                                        {{-- Tombol update quantity --}}
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            Update
                                        </button>
                                    </form>
                                </td>

                                {{-- Total harga berdasarkan quantity --}}
                                <td>
                                    Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </td>

                                {{-- Tombol menghapus produk dari keranjang --}}
                                <td>
                                    <form method="POST"
                                          action="{{ route('cart.destroy', $item->id) }}"
                                          onsubmit="return confirm('Are you sure you want to remove this item from the cart?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Remove
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>

                {{-- Tombol menuju halaman checkout --}}
                <a href="{{ route('checkout') }}" class="btn btn-primary">
                    Proceed to Checkout
                </a>

            @else

                {{-- Ditampilkan jika keranjang masih kosong --}}
                <p>Your cart is empty.</p>

            @endif

        </div>
    </div>
</div>

@endsection