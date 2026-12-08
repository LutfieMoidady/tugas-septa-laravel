# Pertemuan 14 — Autentikasi dan Otorisasi

Contoh Portal Akademik dan tugas E-Perpustakaan dari PDF sudah diterapkan pada proyek ini.

## Perintah terminal

Koneksi database menggunakan MySQL Laragon: host `127.0.0.1`, port `3306`, database `belajar_laravel`, username `root`. Atur password lokal di `.env` jika diperlukan. Nyalakan MySQL dari Laragon, lalu buat database sebelum menjalankan migrasi:

```sql
CREATE DATABASE IF NOT EXISTS belajar_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Akun yang pernah dibuat di SQLite tidak otomatis dipindahkan ke MySQL.

Jalankan dari folder proyek:

```powershell
cd C:\laragon\www\belajar-laravel
php artisan migrate
php artisan route:list
php artisan serve
```

Migrasi penambahan kolom role sudah dijalankan. Menjalankan migrate kembali hanya menjalankan migrasi yang belum diterapkan.

Perintah pembuatan berkas berikut adalah referensi langkah PDF; berkasnya sudah dibuat sehingga tidak perlu dijalankan lagi:

```powershell
php artisan make:migration add_role_to_users_table --table=users
php artisan make:middleware CekRole
php artisan make:controller AuthController
php artisan make:controller PerpusAuthController
```

PDF menggunakan migrate:fresh. Proyek ini menggunakan migrasi tambahan dan migrate agar data yang sudah ada tetap tersimpan. migrate:fresh menghapus semua tabel.

## Contoh: Portal Akademik

| Method | URL | Fungsi / akses |
| --- | --- | --- |
| GET / POST | /register | Form / proses pendaftaran admin atau mahasiswa |
| GET / POST | /login | Form / proses login akun akademik |
| GET | /dashboard | Dashboard admin atau mahasiswa yang sudah login |
| POST | /logout | Logout melalui tombol pada dashboard |
| GET | /panel-admin | Khusus admin |
| GET | /krs-mahasiswa | Khusus mahasiswa |

Mulai dari http://127.0.0.1:8000/register atau http://belajar-laravel.test/register jika menggunakan virtual host Laragon.

## Tugas: E-Perpustakaan

| Method | URL | Fungsi / akses |
| --- | --- | --- |
| GET / POST | /perpus/register | Form / proses pendaftaran pustakawan atau anggota |
| GET / POST | /perpus/login | Form / proses login akun perpustakaan |
| GET | /perpus/dashboard | Dashboard pustakawan atau anggota yang sudah login |
| POST | /perpus/logout | Logout melalui tombol pada dashboard |
| GET | /perpus/kelola-buku | Khusus pustakawan |
| GET | /perpus/pinjam-buku | Khusus anggota |

Mulai dari http://127.0.0.1:8000/perpus/register.

Halaman kelola buku dan pinjam buku merupakan halaman demonstrasi hak akses sesuai ruang lingkup tugas autentikasi, belum menyediakan CRUD atau transaksi peminjaman.

## Alur pengujian di browser

1. Buka /dashboard tanpa login: diarahkan ke /login. Buka /perpus/dashboard tanpa login: diarahkan ke /perpus/login.
2. Daftar sebagai mahasiswa, lalu login. Dashboard menampilkan nama, email, dan badge role.
3. Buka KRS: berhasil. Buka panel admin melalui menu pengujian: mendapatkan HTTP 403.
4. Logout menggunakan tombol. Daftar akun admin dengan email berbeda, login, lalu ulangi pengujian: panel admin berhasil dan KRS ditolak.
5. Ulangi melalui portal perpustakaan dengan akun anggota dan pustakawan. Anggota hanya boleh membuka pinjam buku; pustakawan hanya boleh membuka kelola buku.
6. Coba email duplikat, password kurang dari 6 karakter saat registrasi, serta password salah saat login: tampil pesan kesalahan.
7. Setelah logout, akses kembali dashboard: harus login lagi.

Kedua portal memakai tabel users dan sesi yang sama. Gunakan email berbeda untuk setiap akun dan logout sebelum berpindah akun. Login hanya menerima role milik portal terkait.

## Implementasi

- [Route](routes/web.php): route bernama, middleware auth/guest, pembatasan role, dan throttle pada pengiriman login/registrasi.
- [Model User](app/Models/User.php): role masuk atribut Fillable. Contoh PDF yang menempatkan role tanpa tipe di casts telah diperbaiki mengikuti format model Laravel proyek.
- [Migrasi role](database/migrations/2026_11_18_000000_add_role_to_users_table.php): nilai awal mahasiswa.
- [CekRole](app/Http/Middleware/CekRole.php) dan [alias middleware](bootstrap/app.php): validasi role dan pengalihan login.
- [AuthController](app/Http/Controllers/AuthController.php) dan [PerpusAuthController](app/Http/Controllers/PerpusAuthController.php): validasi, Hash::make, Auth::attempt, regenerasi sesi, dan logout.
- [Tampilan](resources/views): form dengan CSRF, pesan validasi, dashboard, menu sesuai role, menu pengujian 403, dan halaman akses ditolak.

Pilihan admin/pustakawan pada registrasi mengikuti skenario latihan PDF. Untuk aplikasi publik, pemberian role tersebut perlu dibatasi kepada pengelola.

## Pemeriksaan yang sudah dijalankan

- Migrasi berhasil.
- Route terdaftar.
- Semua Blade berhasil dikompilasi.
- Sintaks kedua controller dan middleware valid.

Alur interaktif browser pada daftar di atas belum diuji.
