<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-2">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <img src="{{ asset('Logo.png') }}" alt="Logo" height="42">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
        <li class="nav-item">
          <a class="nav-link px-3 rounded-pill {{ request()->routeIs('home') ? 'active bg-primary text-white' : '' }}" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 rounded-pill {{ request()->routeIs('cart.*') ? 'active bg-primary text-white' : '' }}" href="{{ route('cart.index') }}">Keranjang</a>
        </li>
        @auth
          @if(Auth::user()->role === 'admin')
          <li class="nav-item">
            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('dashboard') ? 'active bg-primary text-white' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
          </li>
          @else
          <li class="nav-item">
            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('orders.*', 'order.*') ? 'active bg-primary text-white' : '' }}" href="{{ route('orders.index') }}">Pesanan</a>
          </li>
          @endif
          <li class="nav-item">
            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('profile.*') ? 'active bg-primary text-white' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
          </li>
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="nav-link btn btn-link px-3 rounded-pill text-decoration-none">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('login') ? 'active bg-primary text-white' : '' }}" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('register') ? 'active bg-primary text-white' : '' }}" href="{{ route('register') }}">Register</a>
          </li>
        @endauth
      </ul>
      <form action="{{ route('home') }}" method="GET" class="d-flex gap-2" role="search">
        <input class="form-control rounded-pill" type="search" name="search" value="{{ request('search') }}" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-primary rounded-pill px-4" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
