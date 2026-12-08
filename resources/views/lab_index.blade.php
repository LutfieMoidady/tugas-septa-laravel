<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Laboratorium</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        nav { margin: 20px 0; }
        nav a { margin-right: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2c3e50; color: white; }
        .tersedia { color: green; font-weight: bold; }
        .maintenance { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Direktori Laboratorium Komputer</h1>

        <nav>
            <a href="{{ url('/laboratorium') }}">Semua Lab</a>
            <a href="{{ url('/laboratorium/status/tersedia') }}">Tersedia</a>
            <a href="{{ url('/laboratorium/status/maintenance') }}">Maintenance</a>
        </nav>

        <p>Filter aktif: <b>{{ ucfirst($status_aktif) }}</b></p>
        <p>Total PC yang ditampilkan: <b>{{ $total_pc }} unit</b></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Laboratorium</th>
                    <th>Penanggung Jawab</th>
                    <th>Kapasitas PC</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar_lab as $lab)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lab['kode_lab'] }}</td>
                        <td>{{ $lab['nama_lab'] }}</td>
                        <td>{{ $lab['penanggung_jawab'] }}</td>
                        <td>{{ $lab['kapasitas_pc'] }} unit</td>
                        <td>
                            @if ($lab['status'] === 'Tersedia')
                                <span class="tersedia">Tersedia</span>
                            @else
                                <span class="maintenance">Sedang Maintenance</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada laboratorium untuk status ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>