<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StokPintar</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; background: #f3f6f4; color: #17261f; }
        header { background: #12664f; color: #fff; padding: 12px 16px; display: flex; flex-wrap: wrap; gap: 16px; align-items: center; }
        header a { color: #fff; }
        main { max-width: 860px; margin: 0 auto; padding: 16px; }
        .card { background: #fff; border-radius: 12px; padding: 16px; margin-bottom: 16px; box-shadow: 0 1px 4px #0001; overflow-x: auto; }
        .stats { display: flex; gap: 12px; }
        .stats .card { flex: 1; }
        .stats b { display: block; font-size: 28px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 10px 8px; border-bottom: 1px solid #e5ebe8; text-align: left; }
        input, select { width: 100%; padding: 10px; margin: 4px 0 12px; border: 1px solid #c5d1cb; border-radius: 8px; }
        button, .btn { display: inline-block; background: #12664f; color: #fff; border: 0; border-radius: 8px; padding: 9px 14px; text-decoration: none; cursor: pointer; }
        .red { background: #b3261e; }
        .tag { padding: 3px 8px; border-radius: 99px; font-size: 13px; background: #dcf3e6; }
        .tag.low { background: #fde2e2; color: #8c1d18; }
        .error { color: #b3261e; }
    </style>
</head>
<body>
    <header>
        <strong>StokPintar</strong>
        @auth
            <a href="{{ route('dashboard') }}">Stok</a>
            <a href="{{ route('movements.create') }}">Catat</a>
            @if (auth()->user()->role === 'pemilik')
                <a href="{{ route('laporan') }}">Riwayat</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf <button>Keluar ({{ auth()->user()->name }})</button></form>
        @endauth
    </header>
    <main>
        @if (session('ok')) <div class="card">{{ session('ok') }}</div> @endif
        @if ($errors->any()) <div class="card error">{{ $errors->first() }}</div> @endif
        @yield('content')
    </main>
</body>
</html>
