@extends('layout')

@section('content')
    <div class="card">
        <h2>{{ $product->exists ? 'Ubah' : 'Tambah' }} Barang</h2>
        <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <label>Nama barang <input name="name" value="{{ old('name', $product->name) }}" required></label>
            <label>Stok minimum <input type="number" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required></label>
            <button>Simpan</button>
        </form>
        @if ($product->exists)
            <form method="POST" action="{{ route('products.destroy', $product) }}">
                @csrf @method('DELETE')
                <p><button class="red">Hapus barang</button></p>
            </form>
        @endif
    </div>
@endsection
