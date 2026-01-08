<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::select(
                'jurusan',
                DB::raw('count(*) as total')
            )
            ->groupBy('jurusan')
            ->get();
        return view('statistik.index', compact('data'));
    }
}