<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;

// Pertemuan 14: contoh autentikasi Portal Akademik.
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'tampilRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'prosesRegister'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth', 'role:admin,mahasiswa'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('/panel-admin', 'portal_halaman', [
        'judul' => 'Panel Ruang Server Admin',
        'pesan' => 'Halo Admin! Kamu memiliki hak akses penuh di halaman ini.',
        'dashboard' => 'dashboard',
    ])->middleware('role:admin')->name('panel-admin');
    Route::view('/krs-mahasiswa', 'portal_halaman', [
        'judul' => 'Halaman Pengisian KRS Mahasiswa',
        'pesan' => 'Silakan pilih mata kuliah sesuai peminatan kamu semester ini.',
        'dashboard' => 'dashboard',
    ])->middleware('role:mahasiswa')->name('krs-mahasiswa');
});

// Pertemuan 14: tugas autentikasi Portal E-Perpustakaan.
Route::prefix('perpus')->name('perpus.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', [PerpusAuthController::class, 'register'])->name('register');
        Route::post('/register', [PerpusAuthController::class, 'simpanRegister'])->middleware('throttle:10,1')->name('register.store');
        Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
        Route::post('/login', [PerpusAuthController::class, 'cekLogin'])->middleware('throttle:5,1')->name('login.store');
    });
    Route::middleware(['auth', 'role:pustakawan,anggota'])->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [PerpusAuthController::class, 'logout'])->name('logout');
        Route::view('/kelola-buku', 'portal_halaman', [
            'judul' => 'Manajemen Buku Perpustakaan',
            'pesan' => 'Halo Pustakawan! Halaman pengelolaan koleksi buku hanya dapat diakses pustakawan.',
            'dashboard' => 'perpus.dashboard',
        ])->middleware('role:pustakawan')->name('kelola-buku');
        Route::view('/pinjam-buku', 'portal_halaman', [
            'judul' => 'Peminjaman Buku Anggota',
            'pesan' => 'Selamat datang! Halaman peminjaman buku hanya dapat diakses anggota.',
            'dashboard' => 'perpus.dashboard',
        ])->middleware('role:anggota')->name('pinjam-buku');
    });
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nim' => '231011400648',
        'nama' => 'Bima Pratama Setiawan',
        'prodi' => 'Teknik Informatika',
        'semester' => 7
    ]);
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::prefix('perpustakaan')->group(function () {
    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat' => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku/{judul}', function ($judul) {
        $judul_rapi = str_replace('-', ' ', $judul);
        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px;'>
            Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
            <a href='/'>Kembali ke Halaman Utama</a>
            </h2>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px;'>
        Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
        <a href='/'>Kembali ke Halaman Utama</a>
        </h2>";
});

Route::prefix('perpustakaan')->group(function () {

    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat' => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku/{judul}', function ($judul) {

        $judul_rapi = str_replace('-', ' ', $judul);

        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });

});

Route::get('/biodata', function () {
    return view('biodata', [
        'nama' => 'Bima Pratama Setiawan'
    ]);
});

use App\Http\Controllers\MahasiswaController;
Route::get('/mahasiswa', [
    MahasiswaController::class,
    'index'
]);

Route::get('/mahasiswa/{nim}', [
    MahasiswaController::class,
    'detail'
]);

use App\Http\Controllers\MataKuliahController;
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [
        MataKuliahController::class,
        'index'
    ]);

    Route::get('/{kode}', [
        MataKuliahController::class,
        'detail'
    ]);
});

use App\Http\Controllers\LaboratoriumController;
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::get('/mahasiswa-api', function () {
    return view('mahasiswa_api');
});