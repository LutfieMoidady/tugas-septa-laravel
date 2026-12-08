<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::ambilSemua();

        return view('mahasiswa.index', [
            'mahasiswa' => $mahasiswa
        ]);
    }

    public function detail($nim)
    {
        $mhs = Mahasiswa::cariBerdasarkanNim($nim);

        if (!$mhs) {
            abort(404, 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa.detail', [
            'mhs' => $mhs
        ]);
    }
}