@extends('layout')

@section('content')
    <div class="card">
        <h2>{{ $movement ? 'Ubah Catatan: '.$movement->product->name : 'Catat Barang' }}</h2>
        <form method="POST" action="{{ $movement ? route('movements.update', $movement) : route('movements.store') }}">
            @csrf
            @if ($movement)
                @method('PUT')
            @else
                <label>Barang
                    <select name="product_id">
                        @foreach ($products as $p)
                            <option value="{{ $p->id }}" @selected(old('product_id') == $p->id)>{{ $p->name }} (sisa {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </label>
                <label>Jenis
                    <select name="type">
                        <option value="keluar">Keluar (terjual)</option>
                        <option value="masuk" @selected(old('type') === 'masuk')>Masuk (belanja)</option>
                    </select>
                </label>
            @endif
            <label>Jumlah <input type="number" min="1" name="quantity" value="{{ old('quantity', $movement?->quantity) }}" required></label>
            <label>Keterangan <input name="note" value="{{ old('note', $movement?->note) }}"></label>
            <button>Simpan</button>
        </form>
    </div>
@endsection
