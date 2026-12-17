@extends('layout')

@section('title', 'Riwayat Stok')

@section('content')
    <div class="card">
        <div class="card-head">
            <h2>Riwayat <em>stok</em></h2>
            <span class="muted">100 catatan terakhir</span>
        </div>

        <table>
            <thead>
                <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Oleh</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $m->product->name }}</td>
                        <td><span @class(['chip', 'in' => $m->type === 'masuk', 'out' => $m->type !== 'masuk'])>{{ $m->type }}</span></td>
                        <td class="num">{{ $m->type === 'masuk' ? '+' : '−' }}{{ $m->quantity }}</td>
                        <td>{{ $m->user->name }}</td>
                        <td>
                            <div class="cell-actions">
                                <a class="btn sm ghost" href="{{ route('movements.edit', $m) }}"><svg class="i"><use href="#i-edit"/></svg> Ubah</a>
                                <form method="POST" action="{{ route('movements.destroy', $m) }}" onsubmit="return confirm('Hapus catatan ini? Stok akan disesuaikan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn sm danger-ghost" aria-label="Hapus catatan"><svg class="i"><use href="#i-trash"/></svg> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted" style="text-align:center;padding:30px">Belum ada catatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
