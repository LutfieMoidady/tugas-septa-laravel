<?php

namespace App\Models;

class MataKuliah
{
    private static $daftar_matkul = [
        [
            'kode' => 'IF201',
            'nama' => 'Pemrograman Web Lanjut',
            'sks' => 4,
            'semester' => 4,
            'kategori' => 'Wajib',
            'dosen' => 'Septa, S.Kom., M.Kom.',
            'deskripsi' => 'Mempelajari konsep arsitektur MVC, penggunaan framework Laravel, pembuatan RESTful API, serta integrasi basis data modern.'
        ],
        [
            'kode' => 'IF202',
            'nama' => 'Kecerdasan Buatan',
            'sks' => 3,
            'semester' => 4,
            'kategori' => 'Wajib',
            'dosen' => 'Dr. Budi Santoso, M.Kom.',
            'deskripsi' => 'Mempelajari algoritma pencarian, machine learning dasar, dan pengolahan bahasa alami.'
        ],
        [
            'kode' => 'IF305',
            'nama' => 'Pengembangan Game dan Teknologi Imersif',
            'sks' => 3,
            'semester' => 6,
            'kategori' => 'Peminatan',
            'dosen' => 'Septa, S.Kom., M.Kom.',
            'deskripsi' => 'Mempelajari pembuatan aplikasi game 2D/3D serta teknologi AR dan VR.'
        ],
        [
            'kode' => 'IF308',
            'nama' => 'Keamanan Jaringan dan Etika Profesi IT',
            'sks' => 2,
            'semester' => 6,
            'kategori' => 'Wajib',
            'dosen' => 'Rina Wijaya, S.Kom., M.T.',
            'deskripsi' => 'Mempelajari keamanan jaringan, kriptografi, dan etika profesi teknologi informasi.'
        ]
    ];

    public static function semuaData()
    {
        return self::$daftar_matkul;
    }

    public static function cariKode($kode)
    {
        foreach (self::$daftar_matkul as $mk) {
            if (strtoupper($mk['kode']) === strtoupper($kode)) {
                return $mk;
            }
        }

        return null;
    }
}