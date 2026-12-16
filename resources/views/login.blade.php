@extends('layout')

@section('title', 'Masuk')

@section('content')
    <div class="login">
        {{-- Sisi kiri. Taruh gambar di public/images/login-ilustrasi.png untuk menggantikan emoji. --}}
        <section class="login-art">
            <div class="dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>

            <a class="login-brand" href="{{ route('login') }}">
                @include('partials.logo')
                <b>StokPintar</b>
            </a>

            <div class="stage">
                @if (file_exists(public_path('images/login-ilustrasi.png')))
                    <img src="{{ asset('images/login-ilustrasi.png') }}" alt="">
                @else
                    <div class="illu" aria-hidden="true"><span><svg class="i"><use href="#i-box"/></svg></span><span><svg class="i"><use href="#i-cart"/></svg></span><span><svg class="i"><use href="#i-history"/></svg></span><span><svg class="i"><use href="#i-check"/></svg></span></div>
                @endif
            </div>

            <div>
                <h2>Pantau stok, <em>belanja tepat</em> waktu.</h2>
                <p class="sub">Aplikasi inventaris dan peringatan stok minimum untuk warung Anda.</p>
            </div>
        </section>

        <section class="login-panel">
            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf
                <span class="hand">Selamat datang kembali!</span>
                <h1>Masuk</h1>
                <p class="sub">Silakan masuk untuk mengelola stok warung.</p>

                @if ($errors->any())
                    <div class="login-err">{{ $errors->first() }}</div>
                @endif

                <label>Username
                    <input name="username" value="{{ old('username') }}" placeholder="contoh: anjelia.pemilik" autocomplete="username" autofocus required>
                </label>
                <label>Password
                    <input type="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required>
                </label>
                <button class="btn">Masuk <svg class="i"><use href="#i-arrow"/></svg></button>
            </form>
        </section>
    </div>
@endsection
