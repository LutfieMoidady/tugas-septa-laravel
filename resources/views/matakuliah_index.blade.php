<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $judul_halaman }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #2c3e50;
        }

        .info-box {
            background: #eef6ff;
            padding: 15px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        .wajib {
            color: green;
            font-weight: bold;
        }

        .peminatan {
            color: orange;
            font-weight: bold;
        }

        a {
            color: white;
            background: #3498db;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>{{ $judul_halaman }}</h1>

        <div class="info-box">
            Jumlah Mata Kuliah:
            <b>{{ count($data_matkul) }}</b>
            <br>
            Total SKS:
            <b>{{ $total_sks }} SKS</b>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>

            @foreach ($data_matkul as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['sks'] }} SKS</td>
                    <td>{{ $item['semester'] }}</td>

                    <td>
                        @if ($item['kategori'] === 'Wajib')
                            <span class="wajib">Wajib</span>
                        @else
                            <span class="peminatan">Peminatan</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ url('/matakuliah/' . $item['kode']) }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

</body>
</html>