@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses ditolak')
@section('message', (($exception->getMessage() ?? '') !== '' && $exception->getMessage() !== 'Forbidden') ? $exception->getMessage() : 'Akun Anda tidak punya izin untuk membuka halaman ini.')
@section('icon')
    <svg viewBox="0 0 24 24"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5M12 14.5v2.5"/></svg>
@endsection
