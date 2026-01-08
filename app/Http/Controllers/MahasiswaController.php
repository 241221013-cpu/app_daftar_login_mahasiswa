<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // =====================
    // TAMPIL DATA MAHASISWA
    // =====================
    public function index()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa.index', compact('data'));
    }

    // =====================
    // SIMPAN DATA MAHASISWA
    // =====================
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nim'     => 'required',
            'nama'    => 'required',
            'jurusan' => 'required',
        ]);

        // Simpan ke database
        Mahasiswa::create([
            'nim'     => $request->nim,
            'nama'    => $request->nama,
            'jurusan' => $request->jurusan,
        ]);

        return redirect()->route('mahasiswa.index')
                            ->with('success', 'Data mahasiswa berhasil disimpan');
    }

    // =====================
    // HAPUS DATA MAHASISWA
    // =====================
    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();

        return redirect()->route('mahasiswa.index')
                            ->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
