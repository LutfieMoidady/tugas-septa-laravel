<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa API</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 32px; }
        .card { max-width: 900px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #1e293b; }
        .badge { background: #16a34a; color: #fff; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .alert { display: none; margin-top: 16px; padding: 12px 14px; border-radius: 6px; font-size: 14px; }
        .alert-sukses { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .form-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
        .form-row input { flex: 1; min-width: 140px; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn-simpan { background: #2563eb; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 22px; font-size: 14px; }
        th { background: #1e293b; color: #fff; text-align: left; padding: 10px 12px; }
        td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        .btn-hapus { background: #dc2626; color: #fff; border: none; padding: 6px 12px; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Data Mahasiswa (RESTful API)</h2>
            <span class="badge">/api/mahasiswa</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <form id="formTambahMahasiswa" class="form-row">
            <input type="text" id="nim" placeholder="NIM" required>
            <input type="text" id="nama" placeholder="Nama Lengkap" required>
            <input type="text" id="prodi" placeholder="Prodi" required>
            <input type="email" id="email" placeholder="Email (opsional)">
            <button type="submit" class="btn-simpan">+ Tambah</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelBodyMahasiswa">
                <tr><td colspan="5">Memuat data mahasiswa...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_URL = '/api/mahasiswa';

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.textContent = (sukses ? '✓ ' : '✕ ') + teks;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        async function muatDataMahasiswa() {
            try {
                const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                const tbody = document.getElementById('tabelBodyMahasiswa');
                tbody.innerHTML = '';

                if (!res.ok || !json.status) {
                    tbody.innerHTML = '<tr><td colspan="5">Gagal memuat data dari API.</td></tr>';
                    return;
                }

                if (!json.data || json.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5">Belum ada data mahasiswa.</td></tr>';
                    return;
                }

                json.data.forEach((mhs) => {
                    tbody.insertAdjacentHTML('beforeend', `
                        <tr>
                            <td>${escapeHtml(mhs.nim)}</td>
                            <td>${escapeHtml(mhs.nama)}</td>
                            <td>${escapeHtml(mhs.prodi)}</td>
                            <td>${escapeHtml(mhs.email ?? '-')}</td>
                            <td><button type="button" class="btn-hapus" onclick="hapusMahasiswa(${mhs.id})">Hapus</button></td>
                        </tr>
                    `);
                });
            } catch (err) {
                tampilkanPesan('Gagal mengambil data dari server.', false);
            }
        }

        document.getElementById('formTambahMahasiswa').addEventListener('submit', async function (e) {
            e.preventDefault();

            const payload = {
                nim: document.getElementById('nim').value.trim(),
                nama: document.getElementById('nama').value.trim(),
                prodi: document.getElementById('prodi').value.trim(),
                email: document.getElementById('email').value.trim() || null,
            };

            try {
                const res = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();

                if (res.status === 201 && json.status) {
                    tampilkanPesan(json.pesan, true);
                    this.reset();
                    muatDataMahasiswa();
                } else {
                    let detailError = json.pesan || 'Gagal menyimpan data.';
                    if (json.errors) {
                        detailError += ' (' + Object.values(json.errors).flat().join(' | ') + ')';
                    }
                    tampilkanPesan(detailError, false);
                }
            } catch (err) {
                tampilkanPesan('Terjadi kesalahan saat mengirim data.', false);
            }
        });

        async function hapusMahasiswa(id) {
            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                tampilkanPesan(json.pesan || 'Data dihapus.', res.ok && json.status);
                muatDataMahasiswa();
            } catch (err) {
                tampilkanPesan('Gagal menghapus data.', false);
            }
        }

        muatDataMahasiswa();
    </script>
</body>
</html>