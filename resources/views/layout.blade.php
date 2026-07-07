<!DOCTYPE html>
<html lang="en">

<head>

    {{-- Pengaturan karakter dan tampilan responsif --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman yang diambil dari setiap view --}}
    <title>@yield('title')</title>

    {{-- Memanggil Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    {{-- Menampilkan komponen Navbar --}}
    @include('navbar')

    {{-- Menampilkan isi halaman sesuai view yang dipanggil --}}
    @yield('content')

    {{-- Menampilkan komponen Footer --}}
    <x-footer></x-footer>

    {{-- Memanggil Bootstrap JavaScript Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>