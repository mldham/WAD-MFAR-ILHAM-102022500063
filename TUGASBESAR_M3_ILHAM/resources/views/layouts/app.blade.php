<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Laundry Abah')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="{{ asset('css/base.css') }}" />
    @stack('styles')
  </head>

  <body>
    <header class="navbar">
      <a class="merek" href="{{ url('/') }}">
        <img src="{{ asset('img/Logo.png') }}" alt="" width="44" height="44" />
        <span class="teks"><span>Laundry</span> Abah</span>
      </a>
      <nav aria-label="Menu utama">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('order.create') }}" class="{{ request()->routeIs('order.create') ? 'aktif' : '' }}">Order</a>
        <a href="{{ route('order.index') }}" class="{{ request()->routeIs('order.index') ? 'aktif' : '' }}">Cek Pesanan</a>
        @auth('pelanggan')
          <span class="akun-nama">Halo, {{ \Illuminate\Support\Str::words(auth('pelanggan')->user()->nama, 1, '') }}</span>
          <form method="post" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="tautan-keluar">Keluar</button>
          </form>
        @else
          <a href="{{ route('masuk') }}" class="{{ request()->routeIs('masuk') ? 'aktif' : '' }}">Masuk</a>
          <a href="{{ route('daftar') }}" class="tombol-nav {{ request()->routeIs('daftar') ? 'aktif' : '' }}">Daftar</a>
        @endauth
      </nav>
    </header>

    @yield('content')
    @stack('scripts')
  </body>
</html>
