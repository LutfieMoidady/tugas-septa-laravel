<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaApiController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::latest()->get();

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'   => 'required|string|max:50',
            'nama'  => 'required|string|max:150',
            'prodi' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'status' => true,
            'pesan'  => 'Data mahasiswa berhasil disimpan.',
            'data'   => $mahasiswa,
        ], 201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json([
            'status' => true,
            'data'   => $mahasiswa,
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'   => 'sometimes|required|string|max:50',
            'nama'  => 'sometimes|required|string|max:150',
            'prodi' => 'sometimes|required|string|max:100',
            'email' => 'nullable|email|max:150',
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'status' => true,
            'pesan'  => 'Data mahasiswa berhasil diperbarui.',
            'data'   => $mahasiswa,
        ]);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'status' => true,
            'pesan'  => 'Data mahasiswa berhasil dihapus.',
        ]);
    }
}