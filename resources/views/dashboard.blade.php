@extends('layout')

@section('title', 'Stok Barang')

@section('content')
    @php
        $owner = auth()->user()->role === 'pemilik';
        $safe = $products->where('low', false)->count();
    @endphp

    {{-- Banner. Taruh gambar di public/images/hero-stok.png untuk menggantikan emoji. --}}
    <section class="hero">
        <span class="hand">Stok aman, hati tenang!</span>
        <div class="hero-text">
            <p class="eyebrow">Praktis · Akurat · Selalu update</p>
            <h2>Stok terpantau,<br><em>belanja tepat.</em></h2>
            <p>Catat barang masuk dan keluar, StokPintar yang menghitung kapan harus belanja lagi.</p>
            <a class="btn" href="{{ route('movements.create') }}"><svg class="i"><use href="#i-plus"/></svg> Catat Barang</a>
        </div>
        <div class="hero-art">
            @if (file_exists(public_path('images/hero-stok.png')))
                <img src="{{ asset('images/hero-stok.png') }}" alt="">
            @else
                <div class="hero-emoji" aria-hidden="true"><svg class="i"><use href="#i-cart"/></svg></div>
            @endif
        </div>
    </section>

    <div class="stats">
        <div class="stat">
            <span class="ico"><svg class="i"><use href="#i-box"/></svg></span>
            <div><span>Jenis barang</span><b>{{ $products->count() }}</b></div>
        </div>
        <div class="stat red">
            <span class="ico"><svg class="i"><use href="#i-alert"/></svg></span>
            <div><span>Perlu belanja</span><b>{{ $shopping->count() }}</b></div>
        </div>
        <div class="stat yel">
            <span class="ico"><svg class="i"><use href="#i-check"/></svg></span>
            <div><span>Stok aman</span><b>{{ $safe }}</b></div>
        </div>
    </div>

    <section class="card shop-card">
        <div class="card-head">
            <h2>Daftar Belanja <em>Pintar</em></h2>
            @if ($shopping->isNotEmpty())
                <a class="btn wa sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($text) }}">
                    <svg class="i"><use href="#i-send"/></svg> Kirim ke WhatsApp
                </a>
            @endif
        </div>

        @forelse ($shopping as $p)
            @if ($loop->first) <ul class="shop-list"> @endif
                <li>
                    <span class="em">@include('partials.product-icon', ['name' => $p->name])</span>
                    <span class="nm">{{ $p->name }}</span>
                    <span class="qty">beli {{ $p->buy }}</span>
                </li>
            @if ($loop->last) </ul> @endif
        @empty
            <div class="all-ok"><span class="em"><svg class="i"><use href="#i-check"/></svg></span> Semua stok aman, belum perlu belanja.</div>
        @endforelse
    </section>

    <section>
        <div class="card-head">
            <h2>Semua <em>Barang</em></h2>
            @if ($owner)
                <a class="btn green sm" href="{{ route('products.create') }}"><svg class="i"><use href="#i-plus"/></svg> Barang baru</a>
            @endif
        </div>

        <div class="tools">
            <label class="search">
                <svg class="i"><use href="#i-search"/></svg>
                <input type="search" id="cari" placeholder="Cari barang…" autocomplete="off">
            </label>
            <div class="filters" id="filter">
                <button type="button" class="on" data-f="all">Semua</button>
                <button type="button" data-f="low">Perlu belanja</button>
                <button type="button" data-f="ok">Aman</button>
            </div>
        </div>

        <div class="grid" id="grid">
            @foreach ($products as $p)
                @php
                    $pct = min(100, (int) round($p->stock / max($p->min_stock * 2, 1) * 100));
                @endphp
                <article @class(['pcard', 'low' => $p->low && ! $p->soon]) @style(['border-color: #f0c95c' => $p->soon]) data-name="{{ mb_strtolower($p->name) }}" data-low="{{ $p->low ? 1 : 0 }}">
                    <div class="p-top">
                        <span class="p-ico">@include('partials.product-icon', ['name' => $p->name])</span>
                        <div>
                            <div class="p-name">{{ $p->name }}</div>
                            <div class="p-days">{{ $p->days_left === null ? 'Belum ada data penjualan' : 'Habis ± '.$p->days_left.' hari lagi' }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="p-min">Stok tersedia</div>
                        <div class="p-stock">
                            <b>{{ $p->stock }}</b>
                            <span @class(['chip', 'low' => $p->low && ! $p->soon]) @style(['background: #fdf0c8; color: #7a5200' => $p->soon])>{{ $p->soon ? 'Segera habis' : ($p->low ? 'Perlu belanja' : 'Aman') }}</span>
                        </div>
                        <div class="bar" role="img" aria-label="Stok {{ $p->stock }} dari minimum {{ $p->min_stock }}"><i style="width: {{ $pct }}%;{{ $p->soon ? ' background: #e0a100;' : '' }}"></i></div>
                        <div class="p-min">Stok minimum {{ $p->min_stock }}</div>
                    </div>

                    <div class="p-actions">
                        <a class="btn sm green" href="{{ route('movements.create', ['product_id' => $p->id]) }}">Catat</a>
                        @if ($owner)
                            <a class="btn sm ghost" href="{{ route('products.edit', $p) }}" aria-label="Ubah {{ $p->name }}"><svg class="i"><use href="#i-edit"/></svg></a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="empty" id="kosong"><span class="em"><svg class="i"><use href="#i-search"/></svg></span> Barang tidak ditemukan.</div>
    </section>

    <script>
        (function () {
            var cari = document.getElementById('cari');
            var cards = [].slice.call(document.querySelectorAll('#grid .pcard'));
            var tombol = [].slice.call(document.querySelectorAll('#filter button'));
            var kosong = document.getElementById('kosong');
            var mode = 'all';

            function terapkan() {
                var q = cari.value.trim().toLowerCase();
                var tampil = 0;
                cards.forEach(function (c) {
                    var cocokNama = c.dataset.name.indexOf(q) !== -1;
                    var cocokStatus = mode === 'all' || (mode === 'low' ? c.dataset.low === '1' : c.dataset.low === '0');
                    var show = cocokNama && cocokStatus;
                    c.style.display = show ? '' : 'none';
                    if (show) tampil++;
                });
                kosong.style.display = tampil ? 'none' : 'block';
            }

            cari.addEventListener('input', terapkan);
            tombol.forEach(function (b) {
                b.addEventListener('click', function () {
                    mode = b.dataset.f;
                    tombol.forEach(function (x) { x.classList.toggle('on', x === b); });
                    terapkan();
                });
            });
        })();
    </script>
@endsection