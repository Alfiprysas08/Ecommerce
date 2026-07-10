<x-app-layout>

    {{-- Header halaman --}}
    <x-slot name="header">

        <div class="flex items-center justify-between gap-4">

            {{-- Judul halaman --}}
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>

            {{-- Tombol menuju halaman tambah produk --}}
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center rounded-md border border-[#c0c0c0] bg-indigo-600 px-4 py-2 text-sm font-semibold text-black shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Tambah Produk
            </a>

        </div>

    </x-slot>

    {{-- Container utama --}}
    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Menampilkan pesan sukses atau error --}}
            <div class="mb-[20px]">
                @include('layouts.success-error-msg')
            </div>

            {{-- Card daftar produk --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">

                    {{-- ===================== --}}
                    {{-- Form Pencarian Produk --}}
                    {{-- ===================== --}}
                    <div class="mb-4">

                        <form
                            method="GET"
                            action="{{ route('products.index') }}"
                            class="flex items-center gap-2">

                            {{-- Input kata kunci pencarian --}}
                            <input
                                type="text"
                                name="search"
                                placeholder="Cari produk..."
                                value="{{ request('search') }}"
                                class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                            {{-- Tombol cari --}}
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md bg-blue-600 px-3 py-3 text-xs font-semibold text-white transition hover:bg-blue-500">

                                Cari

                            </button>

                        </form>

                    </div>

                    {{-- ===================== --}}
                    {{-- Tabel Daftar Produk --}}
                    {{-- ===================== --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg">

                            {{-- Header tabel --}}
                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        ID
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Nama
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Slug
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Deskripsi
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Harga
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Stok
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Clicks
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Gambar
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Kategori
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>

                            {{-- Isi tabel --}}
                            <tbody>

                                {{-- Menampilkan seluruh produk --}}
                                @foreach($products as $product)

                                    <tr class="bg-white border-b hover:bg-gray-50">

                                        {{-- ID Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->id }}
                                        </td>

                                        {{-- Nama Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->name }}
                                        </td>

                                        {{-- Slug Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->slug }}
                                        </td>

                                        {{-- Deskripsi Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->description }}
                                        </td>

                                        {{-- Harga Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ "Rp" . number_format($product->price, 0, ",", ".") }}
                                        </td>

                                        {{-- Jumlah Stok --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->stock }}
                                        </td>

                                        {{-- Jumlah Klik Produk --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $product->clicks }}
                                        </td>

                                        {{-- Gambar Produk --}}
                                        <td class="px-4 py-3">

                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                class="w-16 h-16 object-cover rounded border border-gray-200">

                                        </td>

                                        {{-- Nama Kategori --}}
                                        <td class="px-4 py-3 text-sm text-gray-700">

                                            {{ $product->product_category
                                                ? $product->product_category->name
                                                : 'Tidak ada kategori' }}

                                        </td>

                                        {{-- Tombol Aksi --}}
                                        <td class="px-4 py-3">

                                            <div class="flex items-center gap-2">

                                                {{-- Tombol Detail --}}
                                                <a href="{{ route('product.detail', $product->slug) }}"
                                                   class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-500">

                                                    Lihat

                                                </a>

                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('products.edit', $product) }}"
                                                   class="inline-flex items-center rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200">

                                                    Edit

                                                </a>

                                                {{-- Form Hapus Produk --}}
                                                <form
                                                    action="{{ route('products.destroy', $product) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus produk dengan ID {{ $product->id }}?')">

                                                    {{-- Token keamanan Laravel --}}
                                                    @csrf

                                                    {{-- Method DELETE --}}
                                                    @method('DELETE')

                                                    {{-- Tombol hapus --}}
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-500">

                                                        Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    {{-- ===================== --}}
                    {{-- Pagination --}}
                    {{-- ===================== --}}
                    <div class="mt-4">

                        {{-- Navigasi halaman --}}
                        {{ $products->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
