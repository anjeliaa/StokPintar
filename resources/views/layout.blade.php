<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris Warung</title>
    <style>
        body { font-family: sans-serif; max-width: 720px; margin: 24px auto; padding: 0 16px; }
        nav { display: flex; gap: 16px; align-items: center; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #ccc; padding: 8px; text-align: left; }
        input, button { padding: 8px; margin: 4px 0; }
        .menipis { background: #fde2e2; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    @auth
        <nav>
            <a href="{{ route('dashboard') }}">Stok</a>
            @if (auth()->user()->role === 'pemilik')
                <a href="{{ route('laporan') }}">Laporan</a>
            @endif
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button>Keluar</button></form>
        </nav>
    @endauth
    @yield('content')
</body>
</html>
