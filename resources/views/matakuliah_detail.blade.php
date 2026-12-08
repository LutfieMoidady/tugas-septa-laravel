<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .card {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #e74c3c;
        }

        p {
            line-height: 1.7;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .deskripsi {
            background: #f1f1f1;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            background: #2c3e50;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Detail Mata Kuliah</h1>

        <p>
            <span class="label">Kode:</span>
            {{ $mk['kode'] }}
        </p>

        <p>
            <span class="label">Nama Mata Kuliah:</span>
            {{ $mk['nama'] }}
        </p>

        <p>
            <span class="label">SKS:</span>
            {{ $mk['sks'] }}
        </p>

        <p>
            <span class="label">Semester:</span>
            {{ $mk['semester'] }}
        </p>

        <p>
            <span class="label">Kategori:</span>
            {{ $mk['kategori'] }}
        </p>

        <p>
            <span class="label">Dosen:</span>
            {{ $mk['dosen'] }}
        </p>

        <div class="deskripsi">
            <b>Deskripsi Mata Kuliah:</b>
            <p>{{ $mk['deskripsi'] }}</p>
        </div>

        <a href="{{ url('/matakuliah') }}">
            Kembali ke Katalog
        </a>
    </div>

</body>
</html>