@extends('layouts.portal')
@section('title', $judul)
@section('content')
    <h1>{{ $judul }}</h1>
    <p>{{ $pesan }}</p>
    <a href="{{ route($dashboard) }}">Kembali ke Dashboard</a>
@endsection
