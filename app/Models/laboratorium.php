<?php

namespace App\Models;

class Laboratorium
{
    private static $data_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Budi Santoso',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, proyektor, dan internet'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'Komputer, router, switch, dan internet'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Multimedia',
            'penanggung_jawab' => 'Andi Pratama',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, proyektor, dan perangkat audio'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Siti Nabila',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, server, dan internet'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Keamanan Siber',
            'penanggung_jawab' => 'Dimas Anggara',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'Komputer, server, dan perangkat jaringan'
        ]
    ];

    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if ($lab['kode_lab'] === $kode) {
                return $lab;
            }
        }

        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        return array_values(array_filter(self::$data_lab, function ($lab) use ($status) {
            return $lab['status'] === $status;
        }));
    }
}