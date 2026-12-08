<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h1 { color: #2c3e50; }
        p { line-height: 1.7; }
        a { display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Detail Laboratorium</h1>

        <p><b>Kode:</b> {{ $lab['kode_lab'] }}</p>
        <p><b>Nama:</b> {{ $lab['nama_lab'] }}</p>
        <p><b>Penanggung jawab:</b> {{ $lab['penanggung_jawab'] }}</p>
        <p><b>Kapasitas PC:</b> {{ $lab['kapasitas_pc'] }} unit</p>
        <p><b>Status:</b> {{ $lab['status'] }}</p>
        <p><b>Fasilitas:</b> {{ $lab['fasilitas'] }}</p>

        <a href="{{ url('/laboratorium') }}">&laquo; Kembali ke Daftar Lab</a>
    </div>
</body>
</html>