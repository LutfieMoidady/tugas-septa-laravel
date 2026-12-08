@extends('layouts.portal')
@section('title', 'Registrasi Portal Akademik')
@section('content')
    <h1>Registrasi Portal Akademik</h1>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Nama Lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
        <label for="email">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        <label for="password">Password (minimal 6 karakter)</label>
        <input id="password" type="password" name="password" minlength="6" maxlength="72" autocomplete="new-password" required>
        <label for="role">Pilih Role Pengguna</label>
        <select id="role" name="role" required>
            <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
            <option value="admin" @selected(old('role', 'mahasiswa') === 'admin')>Admin</option>
        </select>
        <button type="submit">Daftar Sekarang</button>
    </form>
    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    <a href="{{ route('perpus.register') }}">Registrasi E-Perpustakaan</a>
@endsection
