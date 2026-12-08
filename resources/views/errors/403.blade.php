@extends('layouts.portal')
@section('title', '403 Akses Ditolak')
@section('content')
    <h1>403 — Akses Ditolak</h1>
    <p>{{ $exception->getMessage() ?: 'Kamu tidak memiliki hak akses ke halaman ini.' }}</p>
    @auth
        <a href="{{ route(in_array(Auth::user()->role, ['pustakawan', 'anggota'], true) ? 'perpus.dashboard' : 'dashboard') }}">Kembali ke Dashboard</a>
    @else
        <a href="{{ route(request()->is('perpus/*') ? 'perpus.login' : 'login') }}">Login</a>
    @endauth
@endsection
