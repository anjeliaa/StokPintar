@extends('layout')

@section('content')
    <h1>Masuk</h1>
    @error('email') <p class="error">{{ $message }}</p> @enderror
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required></p>
        <p><input type="password" name="password" placeholder="Password" required></p>
        <button>Masuk</button>
    </form>
@endsection
