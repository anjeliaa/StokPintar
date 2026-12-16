{{-- Foto barang: public/images/products/{nama-barang-slug}.png (atau .jpg/.webp). Jika tidak ada, tampil ikon. --}}
@php
    $slug = isset($name) ? \Illuminate\Support\Str::slug($name) : null;
    $foto = null;
    if ($slug) {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            if (file_exists(public_path("images/products/$slug.$ext"))) { $foto = "images/products/$slug.$ext"; break; }
        }
    }
@endphp
@if ($foto)
    <img class="p-img" src="{{ asset($foto) }}" alt="{{ $name }}" loading="lazy">
@else
    <svg class="i"><use href="#i-box"/></svg>
@endif
