@extends('layouts.portal')
@section('title', 'Login E-Perpustakaan')
@section('content')
    <h1>Login E-Perpustakaan</h1>
    <form method="POST" action="{{ route('perpus.login.store') }}">
        @csrf
        <label for="email">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <button type="submit">Masuk (Login)</button>
    </form>
    <p>Belum punya akun? <a href="{{ route('perpus.register') }}">Daftar akun baru</a></p>
    <a href="{{ route('login') }}">Login Portal Akademik</a>
@endsection
