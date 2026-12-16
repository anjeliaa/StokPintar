@extends('layout')

@section('title', ($product->exists ? 'Ubah' : 'Tambah').' Barang')

@section('content')
    <div class="card form-wrap">
        <div class="card-head">
            <h2>{{ $product->exists ? 'Ubah' : 'Tambah' }} <em>barang</em></h2>
        </div>

        <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <label class="field"><span>Nama barang</span>
                <input name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Gula 1 kg" maxlength="100" required>
            </label>
            <label class="field"><span>Stok minimum</span>
                <input type="number" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" placeholder="0" inputmode="numeric" required>
                <small>Saat stok mencapai angka ini, barang masuk Daftar Belanja Pintar.</small>
            </label>

            <div class="form-actions">
                <button class="btn green">Simpan</button>
                <a class="btn ghost" href="{{ route('dashboard') }}">Batal</a>
            </div>
        </form>

        @if ($product->exists)
            <div class="danger-zone">
                <p>Barang yang sudah punya riwayat stok tidak bisa dihapus.</p>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus barang ini?')">
                    @csrf @method('DELETE')
                    <button class="btn danger-ghost sm"><svg class="i"><use href="#i-trash"/></svg> Hapus barang</button>
                </form>
            </div>
        @endif
    </div>
@endsection
