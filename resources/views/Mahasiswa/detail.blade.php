<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>

    <p>NIM: {{ $mhs['nim'] }}</p>
    <p>Nama: {{ $mhs['nama'] }}</p>
    <p>Program Studi: {{ $mhs['prodi'] }}</p>
    <p>IPK: {{ $mhs['ipk'] }}</p>

    <a href="{{ url('/mahasiswa') }}">
        Kembali ke Daftar Mahasiswa
    </a>
</body>
</html>