@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman tidak ditemukan')
@section('message', 'Alamat yang Anda buka tidak ada atau sudah dipindahkan.')
@section('tone', 'warn')
@section('icon')
    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M8.5 11h5"/></svg>
@endsection
