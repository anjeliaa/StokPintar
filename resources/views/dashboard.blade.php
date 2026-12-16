@extends('layout')

@section('content')
    @php($owner = auth()->user()->role === 'pemilik')
    <div class="stats">
        <div class="card">Jenis barang <b>{{ $products->count() }}</b></div>
        <div class="card">Perlu belanja <b>{{ $shopping->count() }}</b></div>
    </div>

    <div class="card">
        <h2>Daftar Belanja Pintar</h2>
        @forelse ($shopping as $p)
            <p><b>{{ $p->name }}</b>: beli {{ $p->buy }}</p>
        @empty
            <p>Semua stok aman.</p>
        @endforelse
        @if ($shopping->isNotEmpty())
            <a class="btn" target="_blank" href="https://wa.me/?text={{ urlencode($text) }}">Kirim ke WhatsApp</a>
        @endif
    </div>

    <div class="card">
        <h2>Stok Barang</h2>
        @if ($owner) <a class="btn" href="{{ route('products.create') }}">+ Barang</a> @endif
        <table>
            <tr><th>Barang</th><th>Stok</th><th>Perkiraan habis</th><th>Status</th>@if ($owner)<th></th>@endif</tr>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>{{ $p->days_left === null ? '-' : $p->days_left.' hari' }}</td>
                    <td><span @class(['tag', 'low' => $p->low])>{{ $p->low ? 'Perlu belanja' : 'Aman' }}</span></td>
                    @if ($owner) <td><a href="{{ route('products.edit', $p) }}">Ubah</a></td> @endif
                </tr>
            @endforeach
        </table>
    </div>
@endsection
