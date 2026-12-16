@extends('layout')

@section('content')
    <h1>Riwayat Stok</h1>
    <table>
        <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Oleh</th></tr>
        @foreach ($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d/m/Y') }}</td>
                <td>{{ $m->product->name }}</td>
                <td>{{ $m->type }}</td>
                <td>{{ $m->quantity }}</td>
                <td>{{ $m->user->name }}</td>
            </tr>
        @endforeach
    </table>
@endsection
