{{-- Logo: pakai public/images/logo.png bila ada, jika tidak pakai ikon bawaan. --}}
@if (file_exists(public_path('images/logo.png')))
    <img class="brand-img" src="{{ asset('images/logo.png') }}" alt="StokPintar">
@else
    <span class="brand-mark"><svg class="i"><use href="#i-cart"/></svg></span>
@endif
