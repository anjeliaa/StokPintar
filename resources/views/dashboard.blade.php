@extends('layout')

@section('content')
    <h1>Stok Barang</h1>
    <table>
        <tr><th>Barang</th><th>Stok</th><th>Minimum</th><th>Status</th></tr>
        @forelse ($products as $p)
            <tr @class(['menipis' => $p->stock <= $p->min_stock])>
                <td>{{ $p->name }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->min_stock }}</td>
                <td>{{ $p->stock <= $p->min_stock ? 'Perlu belanja' : 'Aman' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada barang.</td></tr>
        @endforelse
    </table>
@endsection
