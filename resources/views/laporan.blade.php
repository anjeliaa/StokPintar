@extends('layout')

@section('content')
    <div class="card">
        <h2>Riwayat Stok</h2>
        <table>
            <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Oleh</th><th>Aksi</th></tr>
            @foreach ($movements as $m)
                <tr>
                    <td>{{ $m->created_at->format('d/m/Y') }}</td>
                    <td>{{ $m->product->name }}</td>
                    <td>{{ $m->type }}</td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->user->name }}</td>
                    <td>
                        <a href="{{ route('movements.edit', $m) }}">Ubah</a>
                        <form method="POST" action="{{ route('movements.destroy', $m) }}">@csrf @method('DELETE') <button class="red">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
