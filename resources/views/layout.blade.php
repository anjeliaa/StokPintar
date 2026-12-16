<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'StokPintar') · StokPintar</title>
    <meta name="theme-color" content="#0b3b2a">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/stokpintar.css') }}">
</head>
<body>
    @include('partials.icons')

    @auth
        @php
            $user = auth()->user();
            $owner = $user->role === 'pemilik';
        @endphp
        <div class="app">
            <aside class="side">
                <a class="brand" href="{{ route('dashboard') }}">
                    @include('partials.logo')
                    <span><b>StokPintar</b><small>Stok aman, warung lancar</small></span>
                </a>

                <nav class="nav">
                    <div class="nav-label">Menu</div>
                    <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])>
                        <svg class="i"><use href="#i-box"/></svg> Stok Barang
                    </a>
                    <a href="{{ route('movements.create') }}" @class(['on' => request()->routeIs('movements.create')])>
                        <svg class="i"><use href="#i-plus"/></svg> Catat Barang
                    </a>
                    @if ($owner)
                        <a href="{{ route('laporan') }}" @class(['on' => request()->routeIs('laporan', 'movements.edit')])>
                            <svg class="i"><use href="#i-history"/></svg> Riwayat
                        </a>
                        <a href="{{ route('products.create') }}" @class(['on' => request()->routeIs('products.*')])>
                            <svg class="i"><use href="#i-cart"/></svg> Tambah Barang
                        </a>
                    @endif
                </nav>

                <div class="side-foot">
                    <div class="me">
                        <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span><b>{{ $user->name }}</b><small>{{ $user->role }}</small></span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout"><svg class="i"><use href="#i-logout"/></svg> Keluar</button>
                    </form>
                </div>
            </aside>

            <div class="content">
                <header class="top">
                    <div>
                        <p class="hello">Halo, {{ $user->name }}</p>
                        <h1>@yield('title', 'StokPintar')</h1>
                    </div>
                    <a class="brand top-brand" href="{{ route('dashboard') }}">@include('partials.logo')</a>
                </header>

                <main>
                    @if (session('ok'))
                        <div class="flash"><svg class="i"><use href="#i-check"/></svg> {{ session('ok') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="flash error"><svg class="i"><use href="#i-alert"/></svg> {{ $errors->first() }}</div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        {{-- Navigasi bawah untuk layar HP --}}
        <nav class="tabbar">
            <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])>
                <svg class="i"><use href="#i-box"/></svg> Stok
            </a>
            @if ($owner)
                <a href="{{ route('laporan') }}" @class(['on' => request()->routeIs('laporan', 'movements.edit')])>
                    <svg class="i"><use href="#i-history"/></svg> Riwayat
                </a>
            @endif
            <a class="plus" href="{{ route('movements.create') }}">
                <span class="c"><svg class="i"><use href="#i-plus"/></svg></span> Catat
            </a>
            @if ($owner)
                <a href="{{ route('products.create') }}" @class(['on' => request()->routeIs('products.*')])>
                    <svg class="i"><use href="#i-cart"/></svg> Barang
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="out"><svg class="i"><use href="#i-logout"/></svg> Keluar</button>
            </form>
        </nav>
    @else
        @yield('content')
    @endauth
</body>
</html>
