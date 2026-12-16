@extends('layout')

@section('content')
    <form class="card" method="POST" action="{{ route('login') }}">
        @csrf
        <h2>Masuk</h2>
        <input name="username" value="{{ old('username') }}" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Masuk</button>
    </form>
@endsection
