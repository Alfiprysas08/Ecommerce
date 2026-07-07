{{-- ===================== --}}
{{-- Navbar --}}
{{-- ===================== --}}
<nav class="navbar navbar-expand-lg bg-light">

    <div class="container">

        {{-- Logo atau nama website --}}
        <a class="navbar-brand fw-bold" href="#">
            MyShop
        </a>

        {{-- Tombol menu untuk tampilan mobile --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        {{-- Menu navigasi --}}
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                {{-- Menu Home --}}
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        Home
                    </a>
                </li>

                {{-- Menu Products --}}
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Products
                    </a>
                </li>

                {{-- Menu Cart --}}
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Cart
                    </a>
                </li>

                {{-- Mengecek apakah route login tersedia --}}
                @if (Route::has('login'))

                    {{-- Jika pengguna sudah login --}}
                    @auth

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                    @else

                        {{-- Menu Login --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Log in
                            </a>
                        </li>

                        {{-- Menampilkan menu Register jika route tersedia --}}
                        @if (Route::has('register'))

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    Register
                                </a>
                            </li>

                        @endif

                    @endauth

                @endif

            </ul>

        </div>

    </div>

</nav>