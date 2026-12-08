@extends('layouts.portal')
@section('title', 'Dashboard E-Perpustakaan')
@section('content')
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p>E-Perpustakaan</p>
    <p>Email aktif: <strong>{{ Auth::user()->email }}</strong></p>
    <p>Role: <span class="badge {{ Auth::user()->role === 'pustakawan' ? 'staff' : '' }}">{{ ucfirst(Auth::user()->role) }}</span></p>
    <nav aria-label="Menu sesuai role">
        @if (Auth::user()->role === 'pustakawan')
            <a class="btn" href="{{ route('perpus.kelola-buku') }}">Kelola Buku</a>
        @else
            <a class="btn" href="{{ route('perpus.pinjam-buku') }}">Pinjam Buku</a>
        @endif
    </nav>
    <div class="menu">
        <strong>Menu Pengujian Otorisasi Role</strong>
        <p>Coba kedua halaman. Halaman untuk role lain akan menampilkan 403 Akses Ditolak.</p>
        <a class="btn" href="{{ route('perpus.kelola-buku') }}">Kelola Buku</a>
        <a class="btn" href="{{ route('perpus.pinjam-buku') }}">Pinjam Buku</a>
    </div>
    <form method="POST" action="{{ route('perpus.logout') }}">
        @csrf
        <button class="logout" type="submit">Keluar (Logout)</button>
    </form>
@endsection
