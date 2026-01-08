<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class LaporanController extends Controller
{
    public function index()
    {
        $total = Mahasiswa::count();
        return view('laporan.index', compact('total'));
    }
}