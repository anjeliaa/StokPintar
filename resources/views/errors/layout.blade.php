<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · StokPintar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif; color: #14261d;
            background:
                radial-gradient(circle at 15% 15%, rgba(246, 194, 26, .25), transparent 35%),
                radial-gradient(circle at 90% 95%, rgba(27, 138, 99, .5), transparent 45%),
                linear-gradient(135deg, #0b3b2a, #0f4d37 60%, #12664f);
        }
        .box {
            position: relative; width: min(480px, 100%); text-align: center;
            background: #fff; border-radius: 28px; padding: 44px 34px 36px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .35); overflow: hidden;
        }
        .box::before {
            content: ''; position: absolute; top: -90px; right: -90px; width: 220px; height: 220px;
            border-radius: 50%; background: #fff6d6;
        }
        .ico {
            position: relative; width: 104px; height: 104px; margin: 0 auto 18px; border-radius: 30px;
            display: grid; place-items: center; background: #fde8ea; color: #e8283a;
            box-shadow: 0 14px 28px rgba(232, 40, 58, .2);
        }
        .ico.warn { background: #fff6d6; color: #a67c00; box-shadow: 0 14px 28px rgba(166, 124, 0, .2); }
        .ico svg { width: 54px; height: 54px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .code { position: relative; margin: 0; font-size: 64px; line-height: 1; font-weight: 800; letter-spacing: -.04em; color: #0f4d37; }
        h1 { position: relative; margin: 8px 0 10px; font-size: 22px; letter-spacing: -.02em; }
        .msg { position: relative; margin: 0 auto 26px; max-width: 340px; color: #5d7066; line-height: 1.55; }
        .act { position: relative; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .btn, .ghost {
            display: inline-flex; align-items: center; justify-content: center; padding: 13px 24px;
            border-radius: 999px; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer;
        }
        .btn { background: #e8283a; color: #fff; border: 0; box-shadow: 0 8px 18px rgba(232, 40, 58, .3); }
        .btn:hover { background: #c21a2b; }
        .ghost { background: #fff; color: #0f4d37; border: 1.5px solid #bfe3cf; }
        .ghost:hover { background: #f0f7f2; }
        .brand { margin-top: 26px; font-size: 13px; color: #8a9b92; font-weight: 600; position: relative; }
    </style>
</head>
<body>
    @php
        try { $masuk = auth()->check(); } catch (\Throwable $e) { $masuk = false; }
    @endphp
    <main class="box">
        <div class="ico @yield('tone')">@yield('icon')</div>
        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p class="msg">@yield('message')</p>
        <div class="act">
            <a class="btn" href="{{ $masuk ? route('dashboard') : route('login') }}">{{ $masuk ? 'Ke Stok Barang' : 'Ke halaman masuk' }}</a>
            <a class="ghost" href="javascript:history.back()">Kembali</a>
        </div>
        <p class="brand">StokPintar · Stok aman, warung lancar</p>
    </main>
</body>
</html>
