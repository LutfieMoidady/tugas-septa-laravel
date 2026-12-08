@extends('layouts.portal')
@section('title', 'Dashboard Portal Akademik')
@section('content')
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p>Portal Akademik</p>
    <p>Email aktif: <strong>{{ Auth::user()->email }}</strong></p>
    <p>Role: <span class="badge {{ Auth::user()->role === 'admin' ? 'staff' : '' }}">{{ ucfirst(Auth::user()->role) }}</span></p>
    <nav aria-label="Menu sesuai role">
        @if (Auth::user()->role === 'admin')
            <a class="btn" href="{{ route('panel-admin') }}">Panel Khusus Admin</a>
        @else
            <a class="btn" href="{{ route('krs-mahasiswa') }}">KRS Mahasiswa</a>
        @endif
    </nav>
    <div class="menu">
        <strong>Menu Pengujian Otorisasi Role</strong>
        <p>Coba kedua halaman. Halaman untuk role lain akan menampilkan 403 Akses Ditolak.</p>
        <a class="btn" href="{{ route('panel-admin') }}">Panel Khusus Admin</a>
        <a class="btn" href="{{ route('krs-mahasiswa') }}">KRS Mahasiswa</a>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="logout" type="submit">Keluar (Logout)</button>
    </form>
@endsection
