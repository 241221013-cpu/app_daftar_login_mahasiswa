<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalMahasiswa' => Mahasiswa::count()
        ]);
    }
}
