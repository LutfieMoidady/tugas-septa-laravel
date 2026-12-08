@extends('layouts.portal')
@section('title', 'Login Portal Akademik')
@section('content')
    <h1>Login Portal Akademik</h1>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <button type="submit">Masuk (Login)</button>
    </form>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a></p>
    <a href="{{ route('perpus.login') }}">Login E-Perpustakaan</a>
@endsection
