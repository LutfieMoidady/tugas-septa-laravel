<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        return view('lab_index', [
            'daftar_lab' => $daftar_lab,
            'total_pc' => array_sum(array_column($daftar_lab, 'kapasitas_pc')),
            'status_aktif' => 'semua'
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Laboratorium tidak ditemukan.');
        }

        return view('lab_detail', ['lab' => $lab]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $nama_status = match (strtolower($status)) {
            'tersedia' => 'Tersedia',
            'maintenance' => 'Sedang Maintenance',
            default => abort(404, 'Status tidak ditemukan.')
        };

        $daftar_lab = Laboratorium::filterBerdasarkanStatus($nama_status);

        return view('lab_index', [
            'daftar_lab' => $daftar_lab,
            'total_pc' => array_sum(array_column($daftar_lab, 'kapasitas_pc')),
            'status_aktif' => strtolower($status)
        ]);
    }
}