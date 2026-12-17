@extends('errors.layout')

@section('code', '500')
@section('title', 'Terjadi kesalahan')
@section('message', 'Ada masalah di sisi aplikasi. Coba lagi sebentar lagi, atau hubungi pengelola jika terus berulang.')
@section('icon')
    <svg viewBox="0 0 24 24"><path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4M12 17.5v.01"/></svg>
@endsection
