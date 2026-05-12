<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Klpkmhs;
use App\Models\Mahasiswa;

class KlpkmhsController extends Controller
{
    // 📌 Semua user bisa lihat semua kelompok
    public function index()
{
    $kelompok = Klpkmhs::all()->map(function ($klp) {
        // $klp->anggota sudah array karena di-cast
        $anggotaNim = $klp->anggota ?? [];

        // ambil data mahasiswa berdasarkan NIM
        $anggota = Mahasiswa::whereIn('nim', $anggotaNim)
            ->get(['nim', 'nama', 'file_path']);

        return [
            'id' => $klp->id,
            'nama_klp' => $klp->nama_klp,
            'kategori' => $klp->kategori,
            'mode' => $klp->mode,
            'anggota' => $anggota,
        ];
    });

    return response()->json($kelompok);
}


    // 📌 Hanya admin yang bisa tambah kelompok
    public function store(Request $request)
    {
        // cek posisi user
        if ($request->user()->posisi !== 'Admin') {
            return response()->json([
                'status' => 0,
                'message' => 'Hanya admin yang bisa menambah kelompok'
            ], 403);
        }

        $validated = $request->validate([
            'nama_klp' => 'required|string|max:25',
            'kategori' => 'required|string|max:25',
            'anggota' => 'required|array|min:2',
        ]);

        $kelompok = Klpkmhs::create([
            'nama_klp' => $validated['nama_klp'],
            'kategori' => $validated['kategori'],
            'anggota' => $validated['anggota'],
        ]);

        return response()->json([
            'status' => 1,
            'message' => 'Kelompok berhasil ditambahkan',
            'data' => $kelompok
        ]);
    }

    // 📌 Generate kelompok otomatis berdasarkan kategori
    public function random(Request $request)
    {
        // cek posisi user
        if ($request->user()->posisi !== 'Admin') {
            return response()->json([
                'status' => 0,
                'message' => 'Hanya admin yang bisa generate kelompok'
            ], 403);
        }

        $validated = $request->validate([
            'kategori' => 'required|string|max:25',
            'mahasiswa' => 'required|array|min:2', // daftar mahasiswa (NIM)
        ]);

        $mahasiswa = $validated['mahasiswa'];
        shuffle($mahasiswa); // acak urutan mahasiswa

        $kelompokList = [];
        $chunked = array_chunk($mahasiswa, (int)$validated['kategori']);

        foreach ($chunked as $index => $anggota) {
            $kelompokList[] = Klpkmhs::create([
                'nama_klp' => "Kelompok " . ($index + 1),
                'kategori' => $validated['kategori'],
                'anggota' => $anggota,
            ]);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Kelompok random berhasil dibuat',
            'data' => $kelompokList
        ]);
    }
    public function destroy($id)
{
    $kelompok = Klpkmhs::findOrFail($id);
    $kelompok->delete();

    return response()->json([
        'status' => 1,
        'message' => 'Kelompok berhasil dihapus'
    ]);
}

}
