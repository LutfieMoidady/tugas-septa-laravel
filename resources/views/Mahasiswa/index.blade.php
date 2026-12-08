<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>IPK</th>
            <th>Aksi</th>
        </tr>

        @foreach ($mahasiswa as $mhs)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mhs['nim'] }}</td>
                <td>{{ $mhs['nama'] }}</td>
                <td>{{ $mhs['prodi'] }}</td>
                <td>{{ $mhs['ipk'] }}</td>
                <td>
                    <a href="{{ url('/mahasiswa/' . $mhs['nim']) }}">
                        Detail
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>