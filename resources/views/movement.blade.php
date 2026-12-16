@extends('layout')

@section('title', $movement ? 'Ubah Catatan' : 'Catat Barang')

@section('content')
    <div class="card form-wrap">
        <div class="card-head">
            <h2>
                @if ($movement)
                    {{ $movement->product->name }}
                @else
                    Catat <em>stok</em> masuk / keluar
                @endif
            </h2>
        </div>

        <form method="POST" action="{{ $movement ? route('movements.update', $movement) : route('movements.store') }}">
            @csrf
            @if ($movement)
                @method('PUT')
            @else
                @php($dipilih = old('product_id', request('product_id')))
                <label class="field"><span>Barang</span>
                    <select name="product_id">
                        @foreach ($products as $p)
                            <option value="{{ $p->id }}" @selected($dipilih == $p->id)>{{ $p->name }} (sisa {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </label>

                <div class="field"><span>Jenis</span>
                    <div class="seg">
                        <label>
                            <input type="radio" name="type" value="keluar" @checked(old('type', 'keluar') === 'keluar')>
                            <span class="out"><svg class="i"><use href="#i-up"/></svg> Keluar (terjual)</span>
                        </label>
                        <label>
                            <input type="radio" name="type" value="masuk" @checked(old('type') === 'masuk')>
                            <span class="in"><svg class="i"><use href="#i-down"/></svg> Masuk (belanja)</span>
                        </label>
                    </div>
                </div>
            @endif

            <label class="field"><span>Jumlah</span>
                <input type="number" min="1" name="quantity" value="{{ old('quantity', $movement?->quantity) }}" placeholder="0" inputmode="numeric" required>
            </label>
            <label class="field"><span>Keterangan <small style="display:inline;font-weight:400">(opsional)</small></span>
                <input name="note" value="{{ old('note', $movement?->note) }}" placeholder="Contoh: belanja di pasar" maxlength="200">
            </label>

            <div class="form-actions">
                <button class="btn green">Simpan</button>
                <a class="btn ghost" href="{{ $movement ? route('laporan') : route('dashboard') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
