@extends('template.layouts')

{{-- Judul halaman menggunakan nama produk --}}
@section('title', $product->name)

{{-- Isi halaman detail produk --}}
@section('content')

<div class="container py-4">
    <div class="row g-4">

        {{-- ===================== --}}
        {{-- Gambar Produk --}}
        {{-- ===================== --}}
        <div class="col-md-6">

            {{-- Menampilkan gambar produk --}}
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="img-fluid rounded">

        </div>

        {{-- ===================== --}}
        {{-- Detail Produk --}}
        {{-- ===================== --}}
        <div class="col-md-6">

            {{-- Nama produk --}}
            <h1>{{ $product->name }}</h1>

            {{-- Kategori produk --}}
            <p class="text-muted">
                Category: {{ $product->product_category->name }}
            </p>

            {{-- Harga produk --}}
            <h3 class="text-primary">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </h3>

            {{-- Deskripsi produk --}}
            <p>{{ $product->description }}</p>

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

            {{-- Form untuk menambahkan produk ke keranjang --}}
            <form method="POST" action="{{ route('cart.store') }}">

                {{-- Token keamanan Laravel --}}
                @csrf

                {{-- Mengirim ID produk yang dipilih --}}
                <input
                    type="hidden"
                    name="product_id"
                    value="{{ $product->id }}">

                {{-- Tombol tambah ke keranjang --}}
                <button type="submit" class="btn btn-success">
                    Add to Cart
                </button>

            </form>

        </div>

        {{-- ===================== --}}
        {{-- Produk Rekomendasi --}}
        {{-- ===================== --}}
        <div class="col-12">

            {{-- Judul rekomendasi --}}
            <h4>Recommended Products</h4>

            <div class="row g-4">

                {{-- Menampilkan daftar produk rekomendasi --}}
                @foreach ($product_recommendations as $recommendation)

                    <div class="col-md-3 d-flex justify-content-center">

                        {{-- Memanggil komponen Product Card --}}
                        <x-product-card
                            :name="$recommendation->name"
                            :price="$recommendation->price"
                            :image="$recommendation->image"
                            :slug="$recommendation->slug"
                        />

                    </div>

                @endforeach

            </div>

        </div>

    </div>
</div>

@endsection