@extends('template.layouts')

{{-- Judul halaman --}}
@section('title', 'Home Page')

{{-- Isi halaman Home --}}
@section('content')

<div class="container py-4">
    <div class="row g-4">

        {{-- ===================== --}}
        {{-- Banner Selamat Datang --}}
        {{-- ===================== --}}
        <div class="col-12">
            <div class="border rounded-3 shadow-sm bg-light p-4 p-md-5 text-center">

                {{-- Judul banner --}}
                <h1 class="mb-3 fw-semibold">
                    Selamat Datang di Toko Kami
                </h1>

                {{-- Deskripsi singkat --}}
                <p class="mb-0 text-muted">
                    Temukan produk terbaik dengan harga yang tidak tertandingi!
                </p>

            </div>
        </div>

        {{-- ===================== --}}
        {{-- Filter Kategori Produk --}}
        {{-- ===================== --}}
        <div class="col-12">

            <div class="d-flex flex-wrap justify-content-center gap-2">

                {{-- Tombol untuk menampilkan semua produk --}}
                <a href="{{ route('home') }}"
                   class="btn {{ $activeCategory ? 'btn-outline-primary' : 'btn-primary' }}">
                    All
                </a>

                {{-- Menampilkan seluruh kategori produk --}}
                @foreach ($categories as $category)

                    <a
                        href="{{ route('category.products', $category->slug) }}"
                        class="btn {{ $activeCategory?->id === $category->id ? 'btn-primary' : 'btn-outline-primary' }}"
                    >
                        {{ $category->name }}
                    </a>

                @endforeach

            </div>

        </div>

        {{-- ===================== --}}
        {{-- Daftar Produk --}}
        {{-- ===================== --}}

        {{-- Menampilkan seluruh produk --}}
        @forelse ($products as $product)

            <div class="col-md-4 d-flex justify-content-center">

                {{-- Memanggil komponen Product Card --}}
                <x-product-card
                    :name="$product->name"
                    :price="$product->price"
                    :image="$product->image"
                    :slug="$product->slug"
                />

            </div>

        @empty

            {{-- Ditampilkan jika tidak ada produk --}}
            <div class="col-12">
                <p class="text-center">
                    No products available.
                </p>
            </div>

        @endforelse

        {{-- ===================== --}}
        {{-- Navigasi Pagination --}}
        {{-- ===================== --}}
        <div class="d-flex justify-content-center">

            {{-- Menampilkan pagination Bootstrap 5 --}}
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}

        </div>

    </div>
</div>

@endsection