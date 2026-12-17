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
                    <span class="pw">
                        <input id="pw" type="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan password" aria-pressed="false" title="Tampilkan password">
                            <svg class="i eye-on" viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="i eye-off" viewBox="0 0 24 24"><path d="M3 3l18 18M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A17 17 0 0 0 2 12s3.6 7 10 7a10 10 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </span>
                </label>
                <button class="btn">Masuk <svg class="i"><use href="#i-arrow"/></svg></button>
            </form>
        </section>
    </div>

    <script>
        (function () {
            var input = document.getElementById('pw');
            var tombol = document.getElementById('pwToggle');
            tombol.addEventListener('click', function () {
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
                tombol.title = tombol.getAttribute('aria-label');
                tombol.classList.toggle('on', tampil);
                input.focus();
            });
        })();
    </script>
@endsection
